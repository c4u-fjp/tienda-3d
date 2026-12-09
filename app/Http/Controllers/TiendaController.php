<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Firestore;
use Google\Cloud\Core\Timestamp;
use DateTime;

class TiendaController extends Controller
{
    protected $firestore;

    public function __construct(Firestore $firestore)
    {
        $this->firestore = $firestore->database();
    }

    // Página principal: Inicio + Catálogo desde Firestore
    public function index()
    {
        $stockProductos = $this->obtenerProductosFirestore();
        return view('tienda.index', compact('stockProductos'));
    }

    // Vista de Cotizador
    public function vistaCotizar()
    {
        return view('tienda.cotizar');
    }

    // Guardar cotización con cálculos numéricos en Firestore
    public function guardarCotizacion(Request $request)
    {
        $request->validate([
            'pieza_nombre' => 'required|string|max:120',
            'cliente_contacto' => 'required|string|max:120',
            'material' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'peso_total' => 'required|numeric|min:0.1',
            'horas_totales' => 'required|numeric|min:0',
            'total_estimado' => 'required|numeric|min:0',
        ]);

        $this->firestore->collection('cotizaciones')->add([
            'pieza_nombre' => $request->input('pieza_nombre'),
            'cliente_contacto' => $request->input('cliente_contacto'),
            'material' => $request->input('material'),
            'cantidad' => (int) $request->input('cantidad'),
            'peso_total_g' => (float) $request->input('peso_total'),
            'horas_totales' => (float) $request->input('horas_totales'),
            'total_estimado' => (float) $request->input('total_estimado'),
            'estado' => 'Pendiente de revisión',
            'fecha' => new Timestamp(new DateTime()),
        ]);

        return back()->with('success', 'Cotización guardada en Firebase Firestore.');
    }

    // Agregar producto al carrito (Sesión)
    public function agregarCarrito(Request $request)
    {
        $carrito = session()->get('carrito', []);
        $id = $request->input('id');
        $stockDisponible = (int) $request->input('stock', 99);

        $cantidadActual = $carrito[$id]['cantidad'] ?? 0;
        if ($cantidadActual + 1 > $stockDisponible) {
            return back()->with('error', 'No hay suficiente stock disponible para agregar más unidades.');
        }

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                'id' => $id,
                'nombre' => $request->input('nombre'),
                'precio' => (float) $request->input('precio'),
                'material' => $request->input('material'),
                'cantidad' => 1,
            ];
        }

        session()->put('carrito', $carrito);
        return back()->with('success', 'Pieza agregada al carrito.');
    }

    // Procesar VENTA: Guarda el pedido y DESCUENTA el stock numérico en Firestore
    public function checkout(Request $request)
    {
        $request->validate([
            'cliente_nombre' => 'required|string|max:100',
            'cliente_contacto' => 'required|string|max:100',
        ]);

        $carrito = session()->get('carrito', []);
        if (empty($carrito)) {
            return back()->with('error', 'El carrito está vacío.');
        }

        $totalVenta = 0;
        $totalUnidades = 0;

        foreach ($carrito as $item) {
            $totalVenta += $item['precio'] * $item['cantidad'];
            $totalUnidades += $item['cantidad'];

            // Descontar stock real en Firestore si el documento existe en 'productos'
            $prodRef = $this->firestore->collection('productos')->document($item['id']);
            $snapshot = $prodRef->snapshot();
            if ($snapshot->exists()) {
                $stockActual = (int) ($snapshot->data()['stock'] ?? 0);
                $nuevoStock = max(0, $stockActual - $item['cantidad']);
                $prodRef->update([
                    ['path' => 'stock', 'value' => $nuevoStock],
                ]);
            }
        }

        $this->firestore->collection('pedidos')->add([
            'cliente_nombre' => $request->input('cliente_nombre'),
            'cliente_contacto' => $request->input('cliente_contacto'),
            'items' => array_values($carrito),
            'total_unidades' => $totalUnidades,
            'total' => round($totalVenta, 2),
            'estado' => 'Pagado / En proceso',
            'fecha' => new Timestamp(new DateTime()),
        ]);

        session()->forget('carrito');
        return back()->with('success', '¡Venta registrada en Firebase y stock actualizado!');
    }

    // Registrar COMPRA de insumos (filamento, boquillas) o alta de producto en Stock
    public function registrarCompraInsumo(Request $request)
    {
        $request->validate([
            'concepto' => 'required|string|max:120',
            'cantidad' => 'required|numeric|min:1',
            'costo_unitario' => 'required|numeric|min:0.1',
        ]);

        $cantidad = (float) $request->input('cantidad');
        $unitario = (float) $request->input('costo_unitario');
        $totalCompra = round($cantidad * $unitario, 2);

        $this->firestore->collection('compras_insumos')->add([
            'concepto' => $request->input('concepto'),
            'cantidad' => $cantidad,
            'costo_unitario' => $unitario,
            'total' => $totalCompra,
            'fecha' => new Timestamp(new DateTime()),
        ]);

        return back()->with('success', "Compra de insumo registrada por \${$totalCompra} MXN.");
    }

    // Agregar nuevo producto al catálogo en Firestore (para alimentar stock real)
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'material' => 'required|string|max:50',
            'precio' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|string|max:255',
        ]);

        $this->firestore->collection('productos')->add([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion') ?? 'Pieza impresa en 3D.',
            'material' => $request->input('material'),
            'precio' => (float) $request->input('precio'),
            'stock' => (int) $request->input('stock'),
            'imagen' => $request->input('imagen') ?: 'zorro.jpg',
        ]);

        return back()->with('success', 'Producto guardado en Cloud Firestore.');
    }

    // MÓDULO DE REPORTES ANALÍTICOS
    public function reportes()
    {
        $productos = $this->obtenerProductosFirestore(false);
        $pedidos = [];
        $cotizaciones = [];
        $compras = [];

        foreach ($this->firestore->collection('pedidos')->documents() as $doc) {
            if ($doc->exists()) {
                $d = $doc->data();
                $d['id'] = $doc->id();
                $pedidos[] = $d;
            }
        }

        foreach ($this->firestore->collection('cotizaciones')->documents() as $doc) {
            if ($doc->exists()) {
                $d = $doc->data();
                $d['id'] = $doc->id();
                $cotizaciones[] = $d;
            }
        }

        foreach ($this->firestore->collection('compras_insumos')->documents() as $doc) {
            if ($doc->exists()) {
                $d = $doc->data();
                $d['id'] = $doc->id();
                $compras[] = $d;
            }
        }

        // 1. Totales financieros
        $totalVentas = array_reduce($pedidos, fn($sum, $p) => $sum + ($p['total'] ?? 0), 0);
        $totalCompras = array_reduce($compras, fn($sum, $c) => $sum + ($c['total'] ?? 0), 0);
        $utilidadNeta = $totalVentas - $totalCompras;
        $ticketPromedio = count($pedidos) > 0 ? $totalVentas / count($pedidos) : 0;

        // 2. Conteo de ventas por producto (iniciando en 0 con todo el catálogo)
        $rankingProductos = [];
        foreach ($productos as $prod) {
            $rankingProductos[$prod['nombre']] = [
                'nombre' => $prod['nombre'],
                'material' => $prod['material'] ?? 'PLA',
                'stock_actual' => (int) ($prod['stock'] ?? 0),
                'unidades_vendidas' => 0,
                'ingresos_generados' => 0.0,
            ];
        }

        // Sumar unidades e ingresos desde cada pedido registrado en Firestore
        $totalUnidadesVendidas = 0;
        foreach ($pedidos as $pedido) {
            foreach ($pedido['items'] ?? [] as $item) {
                $nombre = $item['nombre'];
                $cant = (int) ($item['cantidad'] ?? 0);
                $sub = (float) (($item['precio'] ?? 0) * $cant);
                $totalUnidadesVendidas += $cant;

                if (!isset($rankingProductos[$nombre])) {
                    $rankingProductos[$nombre] = [
                        'nombre' => $nombre,
                        'material' => $item['material'] ?? 'PLA',
                        'stock_actual' => 0,
                        'unidades_vendidas' => 0,
                        'ingresos_generados' => 0.0,
                    ];
                }
                $rankingProductos[$nombre]['unidades_vendidas'] += $cant;
                $rankingProductos[$nombre]['ingresos_generados'] += $sub;
            }
        }

        // Ordenar de mayor a menor cantidad vendida
        $rankingOrdenado = array_values($rankingProductos);
        usort($rankingOrdenado, fn($a, $b) => $b['unidades_vendidas'] <=> $a['unidades_vendidas']);

        $masVendido = $rankingOrdenado[0] ?? null;
        $menosVendido = !empty($rankingOrdenado) ? $rankingOrdenado[count($rankingOrdenado) - 1] : null;

        // 3. Métricas de cotizaciones y material más usado
        $montoCotizado = array_reduce($cotizaciones, fn($sum, $c) => $sum + ($c['total_estimado'] ?? 0), 0);
        $gramosCotizados = array_reduce($cotizaciones, fn($sum, $c) => $sum + ($c['peso_total_g'] ?? 0), 0);
        $horasCotizadas = array_reduce($cotizaciones, fn($sum, $c) => $sum + ($c['horas_totales'] ?? 0), 0);

        $conteoMateriales = [];
        foreach ($cotizaciones as $cot) {
            $mat = $cot['material'] ?? 'PLA Estándar';
            $conteoMateriales[$mat] = ($conteoMateriales[$mat] ?? 0) + ($cot['peso_total_g'] ?? 0);
        }
        arsort($conteoMateriales);
        $materialTop = array_key_first($conteoMateriales) ?? 'Sin datos';

        // 4. Productos con stock bajo (<= 3 unidades)
        $stockBajo = array_filter($productos, fn($p) => ($p['stock'] ?? 0) <= 3);

        return view('tienda.reportes', compact(
            'pedidos',
            'cotizaciones',
            'compras',
            'totalVentas',
            'totalCompras',
            'utilidadNeta',
            'ticketPromedio',
            'totalUnidadesVendidas',
            'rankingOrdenado',
            'masVendido',
            'menosVendido',
            'montoCotizado',
            'gramosCotizados',
            'horasCotizadas',
            'materialTop',
            'stockBajo'
        ));
    }

    // Exportar reporte en CSV
    public function exportarCsv(string $tipo)
    {
        if (!in_array($tipo, ['pedidos', 'cotizaciones', 'compras_insumos'])) {
            abort(404);
        }

        $docs = $this->firestore->collection($tipo)->documents();
        $filename = "reporte_{$tipo}_print3d_" . date('Y-m-d') . ".csv";

        return response()->streamDownload(function () use ($docs, $tipo) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($tipo === 'pedidos') {
                fputcsv($out, ['ID Pedido', 'Cliente', 'Contacto', 'Piezas', 'Unidades', 'Total MXN', 'Estado']);
                foreach ($docs as $doc) {
                    if (!$doc->exists()) continue;
                    $d = $doc->data();
                    $items = collect($d['items'] ?? [])->map(fn($i) => "{$i['nombre']} (x{$i['cantidad']})")->implode(' | ');
                    fputcsv($out, [$doc->id(), $d['cliente_nombre'] ?? '', $d['cliente_contacto'] ?? '', $items, $d['total_unidades'] ?? 0, $d['total'] ?? 0, $d['estado'] ?? '']);
                }
            } elseif ($tipo === 'cotizaciones') {
                fputcsv($out, ['ID', 'Pieza', 'Contacto', 'Material', 'Cantidad', 'Peso (g)', 'Horas', 'Total MXN', 'Estado']);
                foreach ($docs as $doc) {
                    if (!$doc->exists()) continue;
                    $d = $doc->data();
                    fputcsv($out, [$doc->id(), $d['pieza_nombre'] ?? '', $d['cliente_contacto'] ?? '', $d['material'] ?? '', $d['cantidad'] ?? 1, $d['peso_total_g'] ?? 0, $d['horas_totales'] ?? 0, $d['total_estimado'] ?? 0, $d['estado'] ?? '']);
                }
            } else {
                fputcsv($out, ['ID Compra', 'Concepto', 'Cantidad', 'Costo Unitario MXN', 'Total MXN']);
                foreach ($docs as $doc) {
                    if (!$doc->exists()) continue;
                    $d = $doc->data();
                    fputcsv($out, [$doc->id(), $d['concepto'] ?? '', $d['cantidad'] ?? 0, $d['costo_unitario'] ?? 0, $d['total'] ?? 0]);
                }
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function obtenerProductosFirestore(bool $usarRespaldo = true): array
    {
        $productos = [];
        foreach ($this->firestore->collection('productos')->documents() as $doc) {
            if ($doc->exists()) {
                $data = $doc->data();
                $data['id'] = $doc->id();
                $productos[] = $data;
            }
        }

        if (empty($productos) && $usarRespaldo) {
            return [
                ['id' => 'demo-1', 'nombre' => 'Llavero Zorro Articulado', 'descripcion' => 'Impreso en PLA con articulaciones flexibles.', 'precio' => 45.00, 'material' => 'PLA Estándar', 'imagen' => 'zorro.jpg', 'stock' => 10],
                ['id' => 'demo-2', 'nombre' => 'Figura Enderman', 'descripcion' => 'Modelo coleccionable impreso en PLA multicolor.', 'precio' => 120.00, 'material' => 'PLA Multicolor', 'imagen' => 'enderman.jpg', 'stock' => 5],
                ['id' => 'demo-3', 'nombre' => 'Snoopy Decorativo', 'descripcion' => 'Figura con acabado fino ideal para escritorio.', 'precio' => 95.00, 'material' => 'PLA Estándar', 'imagen' => 'snopy.jpg', 'stock' => 8],
                ['id' => 'demo-4', 'nombre' => 'Dragón Articulado', 'descripcion' => 'Colección Print3d flexible de alta resistencia.', 'precio' => 180.00, 'material' => 'PLA Silk', 'imagen' => 'dragon.jpg', 'stock' => 4],
            ];
        }

        return $productos;
    }
}