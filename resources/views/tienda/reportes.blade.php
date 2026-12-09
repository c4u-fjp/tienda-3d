<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Finanzas — Print3d</title>
    <style>
        :root {
            --bg: #ffffff;
            --surface: #f9fafb;
            --text: #111827;
            --muted: #4b5563;
            --border: #e5e7eb;
            --btn-bg: #0f172a;
            --btn-text: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        .container { max-width: 980px; margin: 0 auto; padding: 0 20px; }

        header { border-bottom: 1px solid var(--border); padding: 18px 0; margin-bottom: 32px; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--text); }
        .brand-name { font-weight: 700; font-size: 1.1rem; }
        .brand-sub { color: var(--muted); font-size: 0.9rem; }
        .nav-links { display: flex; gap: 18px; }
        .nav-link { text-decoration: none; color: var(--text); font-weight: 500; font-size: 0.95rem; }
        .nav-link:hover { text-decoration: underline; }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface);
            margin-bottom: 24px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }
        h1 { font-size: clamp(1.7rem, 3.5vw, 2.2rem); font-weight: 800; }
        .subtitle { color: var(--muted); font-size: 0.95rem; }

        /* Grid de KPIs */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        .kpi-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 18px;
            background: var(--surface);
        }
        .kpi-label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 600; }
        .kpi-value { font-size: 1.65rem; font-weight: 800; margin-top: 4px; }
        .kpi-sub { font-size: 0.82rem; color: var(--muted); margin-top: 4px; }

        /* Destacados: Más vendido / Menos vendido */
        .highlights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 40px;
        }
        .highlight-box {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            background: var(--bg);
        }
        .badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--btn-bg);
            color: var(--btn-text);
            margin-bottom: 8px;
        }
        .badge-outline {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        /* Formularios de registro rápido (Compra / Producto) */
        .forms-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 44px;
        }
        @media (max-width: 768px) { .forms-grid { grid-template-columns: 1fr; } }
        .card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            background: var(--surface);
        }
        .card h3 { font-size: 1.05rem; margin-bottom: 14px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; }
        input, select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.9rem;
            background: #fff;
            margin-bottom: 10px;
        }
        .form-row input, .form-row select { margin-bottom: 0; }

        /* Tablas */
        .report-section { margin-bottom: 44px; }
        .section-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }
        .section-bar h2 { font-size: 1.2rem; font-weight: 800; }
        .table-wrap { border: 1px solid var(--border); border-radius: 8px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; }
        th { background: var(--surface); color: var(--muted); font-weight: 600; padding: 11px 14px; border-bottom: 1px solid var(--border); }
        td { padding: 11px 14px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }

        .btn-dark {
            background: var(--btn-bg);
            color: var(--btn-text);
            border: none;
            border-radius: 6px;
            padding: 9px 16px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--text);
            border-radius: 6px;
            padding: 7px 13px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-outline:hover { background: #f3f4f6; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <header>
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Print3d" style="width: 44px; height: 44px; object-fit: contain; border-radius: 6px;">
                <div>
                    <div class="brand-name">Print3d</div>
                    <div class="brand-sub">Reportes de ventas, inventario y compras · Ticul</div>
                </div>
            </a>
            <div class="nav-links no-print">
                <a href="{{ url('/') }}" class="nav-link">Catálogo / Ventas</a>
                <a href="{{ url('/cotizar') }}" class="nav-link">Cotizador</a>
            </div>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert no-print">{{ session('success') }}</div>
        @endif

        <div class="page-top">
            <div>
                <h1>Reporte General de Operaciones</h1>
                <p class="subtitle">Información calculada desde Cloud Firestore · Corte al {{ date('d/m/Y H:i') }}</p>
            </div>
            <button type="button" class="btn-dark no-print" onclick="window.print()">Imprimir / Guardar PDF</button>
        </div>

        <!-- 1. Resumen Financiero (Ventas vs Compras) -->
        <section class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Ingresos por Ventas</div>
                <div class="kpi-value">${{ number_format($totalVentas, 2) }}</div>
                <div class="kpi-sub">{{ count($pedidos) }} ventas · {{ $totalUnidadesVendidas }} piezas</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Compras de Insumos</div>
                <div class="kpi-value">${{ number_format($totalCompras, 2) }}</div>
                <div class="kpi-sub">{{ count($compras) }} compras registradas</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Utilidad Neta</div>
                <div class="kpi-value">${{ number_format($utilidadNeta, 2) }}</div>
                <div class="kpi-sub">Ventas menos compras</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Ticket Promedio</div>
                <div class="kpi-value">${{ number_format($ticketPromedio, 2) }}</div>
                <div class="kpi-sub">Promedio por venta</div>
            </div>
        </section>

        <!-- 2. Producto Más Vendido vs Menos Vendido -->
        <section class="highlights-grid">
            <div class="highlight-box">
                <span class="badge">Producto más vendido</span>
                @if($masVendido)
                    <h3 style="font-size: 1.25rem; margin-bottom: 4px;">{{ $masVendido['nombre'] }}</h3>
                    <p style="color: var(--muted); font-size: 0.92rem;">
                        <strong>{{ $masVendido['unidades_vendidas'] }}</strong> unidad(es) vendidas ·
                        Ingresos: <strong>${{ number_format($masVendido['ingresos_generados'], 2) }} MXN</strong>
                    </p>
                @else
                    <p style="color: var(--muted);">Sin datos de productos.</p>
                @endif
            </div>

            <div class="highlight-box">
                <span class="badge badge-outline">Producto menos vendido</span>
                @if($menosVendido)
                    <h3 style="font-size: 1.25rem; margin-bottom: 4px;">{{ $menosVendido['nombre'] }}</h3>
                    <p style="color: var(--muted); font-size: 0.92rem;">
                        <strong>{{ $menosVendido['unidades_vendidas'] }}</strong> unidad(es) vendidas ·
                        Stock restante: <strong>{{ $menosVendido['stock_actual'] }}</strong>
                    </p>
                @else
                    <p style="color: var(--muted);">Sin datos de productos.</p>
                @endif
            </div>

            <div class="highlight-box">
                <span class="badge badge-outline">Cotizaciones y Material Top</span>
                <h3 style="font-size: 1.25rem; margin-bottom: 4px;">{{ $materialTop }}</h3>
                <p style="color: var(--muted); font-size: 0.92rem;">
                    {{ number_format($gramosCotizados, 1) }} g · {{ number_format($horasCotizadas, 1) }} h cotizadas (${{ number_format($montoCotizado, 2) }})
                </p>
            </div>
        </section>

        <!-- 3. Registro de Compras y Alta de Stock en Firestore -->
        <section class="forms-grid no-print">
            <form action="{{ route('tienda.compra.insumo') }}" method="POST" class="card">
                <h3>Registrar Compra de Insumo (Gasto)</h3>
                @csrf
                <input type="text" name="concepto" placeholder="Ej. Rollo Filamento PLA Negro 1kg" required>
                <div class="form-row">
                    <input type="number" name="cantidad" step="1" min="1" placeholder="Cantidad (ej. 2)" required>
                    <input type="number" name="costo_unitario" step="0.01" min="1" placeholder="Costo unitario ($)" required>
                </div>
                <button type="submit" class="btn-dark" style="width: 100%; margin-top: 10px;">Guardar Compra en Firebase</button>
            </form>

            <form action="{{ route('tienda.producto.guardar') }}" method="POST" class="card">
                <h3>Agregar Producto al Stock (Firestore)</h3>
                @csrf
                <div class="form-row">
                    <input type="text" name="nombre" placeholder="Nombre del producto" required>
                    <input type="text" name="material" placeholder="Material (ej. PLA / PETG)" required>
                </div>
                <div class="form-row" style="margin-top: 10px;">
                    <input type="number" name="precio" step="0.01" min="1" placeholder="Precio venta ($)" required>
                    <input type="number" name="stock" step="1" min="1" placeholder="Stock inicial" required>
                </div>
                <button type="submit" class="btn-dark" style="width: 100%; margin-top: 10px;">Guardar Producto en Firebase</button>
            </form>
        </section>

        <!-- 4. Ranking de Productos (De más vendido a menos vendido) -->
        <section class="report-section">
            <div class="section-bar">
                <h2>Ranking de Ventas por Producto</h2>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Material</th>
                            <th>Unidades Vendidas</th>
                            <th>Ingresos Generados</th>
                            <th>Stock Actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rankingOrdenado as $idx => $item)
                            <tr>
                                <td><strong>{{ $idx + 1 }}</strong></td>
                                <td>{{ $item['nombre'] }}</td>
                                <td>{{ $item['material'] }}</td>
                                <td><strong>{{ $item['unidades_vendidas'] }}</strong></td>
                                <td>${{ number_format($item['ingresos_generados'], 2) }} MXN</td>
                                <td>
                                    @if($item['stock_actual'] <= 3)
                                        <strong>{{ $item['stock_actual'] }} (Stock bajo)</strong>
                                    @else
                                        {{ $item['stock_actual'] }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center; color: var(--muted);">No hay productos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 5. Detalle de Ventas Registradas -->
        <section class="report-section">
            <div class="section-bar">
                <h2>Historial de Ventas</h2>
                <a href="{{ route('tienda.exportar', 'pedidos') }}" class="btn-outline no-print">Exportar Ventas CSV</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th>Detalle de Piezas</th>
                            <th>Unidades</th>
                            <th>Total Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $pedido)
                            <tr>
                                <td><strong>{{ $pedido['cliente_nombre'] ?? 'Cliente' }}</strong></td>
                                <td>{{ $pedido['cliente_contacto'] ?? '—' }}</td>
                                <td>
                                    @foreach($pedido['items'] ?? [] as $it)
                                        <div>{{ $it['nombre'] }} × {{ $it['cantidad'] }} (${{ number_format($it['precio'], 2) }})</div>
                                    @endforeach
                                </td>
                                <td>{{ $pedido['total_unidades'] ?? 0 }}</td>
                                <td><strong>${{ number_format($pedido['total'] ?? 0, 2) }} MXN</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; color: var(--muted);">Aún no hay ventas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 6. Detalle de Compras de Insumos -->
        <section class="report-section">
            <div class="section-bar">
                <h2>Historial de Compras de Insumos</h2>
                <a href="{{ route('tienda.exportar', 'compras_insumos') }}" class="btn-outline no-print">Exportar Compras CSV</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Cantidad</th>
                            <th>Costo Unitario</th>
                            <th>Total Compra</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compras as $compra)
                            <tr>
                                <td><strong>{{ $compra['concepto'] ?? '' }}</strong></td>
                                <td>{{ $compra['cantidad'] ?? 0 }}</td>
                                <td>${{ number_format($compra['costo_unitario'] ?? 0, 2) }}</td>
                                <td><strong>${{ number_format($compra['total'] ?? 0, 2) }} MXN</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color: var(--muted);">No hay compras registradas todavía.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>