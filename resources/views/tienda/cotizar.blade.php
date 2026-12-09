<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotización — Print3d</title>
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
        .container {
            max-width: 920px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Encabezado */
        header {
            border-bottom: 1px solid var(--border);
            padding: 18px 0;
            margin-bottom: 36px;
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text);
        }
        .brand-name { font-weight: 700; font-size: 1.1rem; }
        .brand-sub { color: var(--muted); font-size: 0.9rem; }
        .nav-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            font-size: 0.95rem;
        }
        .nav-link:hover { text-decoration: underline; }

        /* Alerta */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface);
            margin-bottom: 24px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        /* Layout de cotizador */
        h1 {
            font-size: clamp(1.7rem, 3.5vw, 2.25rem);
            font-weight: 800;
            margin-bottom: 8px;
        }
        .subtitle {
            color: var(--muted);
            margin-bottom: 28px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 24px;
            align-items: start;
            margin-bottom: 56px;
        }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            background: var(--bg);
        }
        .card-result {
            background: var(--surface);
        }
        .card h2 {
            font-size: 1.15rem;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .hint {
            display: block;
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 4px;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.95rem;
            color: var(--text);
            background: #fff;
        }
        input:focus, select:focus {
            outline: 2px solid var(--text);
            outline-offset: 1px;
        }

        /* Resumen y desglose */
        .price-box {
            border-bottom: 1px solid var(--border);
            padding-bottom: 16px;
            margin-bottom: 16px;
        }
        .price-label {
            font-size: 0.85rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .price-total {
            font-size: 2.3rem;
            font-weight: 800;
            margin-top: 4px;
        }
        .price-unit {
            font-size: 0.9rem;
            color: var(--muted);
        }
        .breakdown-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.92rem;
            margin-bottom: 8px;
            color: var(--muted);
        }
        .breakdown-row strong {
            color: var(--text);
        }
        .actions {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-dark {
            width: 100%;
            background: var(--btn-bg);
            color: var(--btn-text);
            border: none;
            border-radius: 6px;
            padding: 12px 18px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-dark:hover { opacity: 0.9; }
        .btn-outline {
            width: 100%;
            background: transparent;
            color: var(--text);
            border: 1px solid var(--text);
            border-radius: 6px;
            padding: 10px 18px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-outline:hover { background: #f3f4f6; }

        /* Tarifas base editables */
        details {
            margin-top: 14px;
            border-top: 1px dashed #d1d5db;
            padding-top: 12px;
        }
        summary {
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">
                <img
                    src="{{ asset('img/logo.jpeg') }}"
                    alt="Logo Print3d"
                    style="width: 44px; height: 44px; object-fit: contain; border-radius: 6px;"
                >
                <div>
                    <div class="brand-name">Print3d</div>
                    <div class="brand-sub">Catálogo y recursos de una tienda de Ticul</div>
                </div>
            </a>
            <a href="{{ url('/') }}" class="nav-link">&larr; Volver al catálogo</a>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <h1>Cotizador de impresión 3D</h1>
        <p class="subtitle">Calcula el costo estimado de tu pieza según su peso en gramos y tiempo de impresión.</p>

        <div class="grid">
            <!-- Formulario de datos de la pieza -->
            <form class="card" id="quoteForm" onsubmit="event.preventDefault(); calculateQuote();">
                <h2>Datos de la pieza</h2>

                <div class="form-group">
                    <label for="piezaNombre">Nombre o referencia de la pieza</label>
                    <input type="text" id="piezaNombre" placeholder="Ej. Llavero zorro articulado / Soporte">
                </div>

                <div class="form-row form-group">
                    <div>
                        <label for="pesoGramos">Peso por pieza (g)</label>
                        <input type="number" id="pesoGramos" min="1" step="0.1" value="25" required>
                        <span class="hint">Según tu laminador (Slicer).</span>
                    </div>
                    <div>
                        <label for="cantidad">Cantidad de piezas</label>
                        <input type="number" id="cantidad" min="1" step="1" value="1" required>
                        <span class="hint">Unidades a imprimir.</span>
                    </div>
                </div>

                <div class="form-row form-group">
                    <div>
                        <label for="tiempoHoras">Tiempo: Horas</label>
                        <input type="number" id="tiempoHoras" min="0" step="1" value="1" required>
                    </div>
                    <div>
                        <label for="tiempoMinutos">Tiempo: Minutos</label>
                        <input type="number" id="tiempoMinutos" min="0" max="59" step="1" value="30" required>
                    </div>
                </div>

                <div class="form-row form-group">
                    <div>
                        <label for="material">Material / Filamento</label>
                        <select id="material">
                            <option value="0.45" data-nombre="PLA Estándar">PLA Estándar ($0.45 / g)</option>
                            <option value="0.60" data-nombre="PLA Silk / Multicolor">PLA Silk / Multicolor ($0.60 / g)</option>
                            <option value="0.55" data-nombre="PETG">PETG ($0.55 / g)</option>
                            <option value="0.75" data-nombre="TPU Flexible">TPU Flexible ($0.75 / g)</option>
                        </select>
                    </div>
                    <div>
                        <label for="margen">Margen / Acabado (%)</label>
                        <select id="margen">
                            <option value="0.20">20% (Estándar)</option>
                            <option value="0.35" selected>35% (Detalle / Pieza única)</option>
                            <option value="0.50">50% (Diseño / Post-proceso)</option>
                        </select>
                    </div>
                </div>

                <details>
                    <summary>Ajustar tarifa por hora de máquina</summary>
                    <div class="form-group" style="margin-top: 12px; margin-bottom: 0;">
                        <label for="tarifaHora">Costo máquina + energía por hora ($ MXN)</label>
                        <input type="number" id="tarifaHora" min="0" step="1" value="25">
                        <span class="hint">Cubre desgaste de impresora, boquilla y consumo eléctrico.</span>
                    </div>
                </details>
            </form>

            <!-- Resultado y envío a Firebase -->
            <aside class="card card-result">
                <h2>Resumen estimado</h2>

                <div class="price-box">
                    <div class="price-label">Total estimado</div>
                    <div class="price-total" id="totalPrecio">$0.00</div>
                    <div class="price-unit" id="precioUnitario">Unitario: $0.00</div>
                </div>

                <div class="breakdown-row">
                    <span>Material (<span id="resPesoTotal">0 g</span>)</span>
                    <strong id="resCostoMaterial">$0.00</strong>
                </div>
                <div class="breakdown-row">
                    <span>Tiempo de máquina (<span id="resTiempoTotal">0.0 h</span>)</span>
                    <strong id="resCostoTiempo">$0.00</strong>
                </div>
                <div class="breakdown-row">
                    <span>Margen / Acabado</span>
                    <strong id="resMargen">$0.00</strong>
                </div>

                <!-- Formulario oculto para guardar en Firestore -->
                <form action="{{ route('tienda.cotizar.guardar') }}" method="POST" style="margin-top: 18px; border-top: 1px solid var(--border); padding-top: 16px;">
                    @csrf
                    <input type="hidden" name="pieza_nombre" id="hiddenPiezaNombre">
                    <input type="hidden" name="material" id="hiddenMaterial">
                    <input type="hidden" name="cantidad" id="hiddenCantidad">
                    <input type="hidden" name="peso_total" id="hiddenPesoTotal">
                    <input type="hidden" name="horas_totales" id="hiddenHorasTotales">
                    <input type="hidden" name="total_estimado" id="hiddenTotalEstimado">

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label for="cliente_contacto">Tu WhatsApp o correo para confirmar</label>
                        <input type="text" name="cliente_contacto" id="cliente_contacto" placeholder="Ej. 997 123 4567" required>
                    </div>

                    <button type="submit" class="btn-dark">Solicitar y guardar cotización</button>
                </form>

                <div class="actions" style="margin-top: 10px;">
                    <button type="button" class="btn-outline" id="btnCopiar">Copiar resumen de cotización</button>
                    <button type="button" class="btn-outline" onclick="window.print()">Imprimir / Guardar PDF</button>
                </div>
            </aside>
        </div>
    </main>

    <script>
        const inputs = [
            'piezaNombre', 'pesoGramos', 'cantidad',
            'tiempoHoras', 'tiempoMinutos', 'material',
            'margen', 'tarifaHora'
        ];

        function formatMoney(amount) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(amount);
        }

        function calculateQuote() {
            const gramos = Math.max(0, parseFloat(document.getElementById('pesoGramos').value) || 0);
            const cantidad = Math.max(1, parseInt(document.getElementById('cantidad').value, 10) || 1);
            const horas = Math.max(0, parseFloat(document.getElementById('tiempoHoras').value) || 0);
            const minutos = Math.min(59, Math.max(0, parseFloat(document.getElementById('tiempoMinutos').value) || 0));
            const costoGramo = parseFloat(document.getElementById('material').value) || 0;
            const margenPct = parseFloat(document.getElementById('margen').value) || 0;
            const tarifaHora = Math.max(0, parseFloat(document.getElementById('tarifaHora').value) || 0);

            const pesoTotal = gramos * cantidad;
            const horasPorPieza = horas + (minutos / 60);
            const horasTotales = horasPorPieza * cantidad;

            const costoMaterial = pesoTotal * costoGramo;
            const costoTiempo = horasTotales * tarifaHora;
            const subtotalBase = costoMaterial + costoTiempo;
            const montoMargen = subtotalBase * margenPct;
            const total = subtotalBase + montoMargen;
            const unitario = total / cantidad;

            const nombrePieza = document.getElementById('piezaNombre').value.trim() || 'Pieza 3D';
            const materialNombre = document.getElementById('material').selectedOptions[0].dataset.nombre;

            document.getElementById('resPesoTotal').textContent = `${pesoTotal.toFixed(1)} g`;
            document.getElementById('resTiempoTotal').textContent = `${horasTotales.toFixed(2)} h`;
            document.getElementById('resCostoMaterial').textContent = formatMoney(costoMaterial);
            document.getElementById('resCostoTiempo').textContent = formatMoney(costoTiempo);
            document.getElementById('resMargen').textContent = formatMoney(montoMargen);
            document.getElementById('totalPrecio').textContent = formatMoney(total);
            document.getElementById('precioUnitario').textContent = `Unitario: ${formatMoney(unitario)}`;

            // Sincronizar campos ocultos para Firestore
            document.getElementById('hiddenPiezaNombre').value = nombrePieza;
            document.getElementById('hiddenMaterial').value = materialNombre;
            document.getElementById('hiddenCantidad').value = cantidad;
            document.getElementById('hiddenPesoTotal').value = pesoTotal.toFixed(1);
            document.getElementById('hiddenHorasTotales').value = horasTotales.toFixed(2);
            document.getElementById('hiddenTotalEstimado').value = total.toFixed(2);

            return {
                nombre: nombrePieza,
                materialNombre,
                cantidad,
                pesoTotal: pesoTotal.toFixed(1),
                horasTotales: horasTotales.toFixed(2),
                totalTexto: formatMoney(total),
                unitarioTexto: formatMoney(unitario)
            };
        }

        inputs.forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('input', calculateQuote);
            el.addEventListener('change', calculateQuote);
        });

        document.getElementById('btnCopiar').addEventListener('click', () => {
            const data = calculateQuote();
            const resumen = [
                `Cotización Print3d — ${data.nombre}`,
                `Material: ${data.materialNombre}`,
                `Cantidad: ${data.cantidad} pza(s)`,
                `Peso total: ${data.pesoTotal} g`,
                `Tiempo total: ${data.horasTotales} h`,
                `Precio unitario: ${data.unitarioTexto}`,
                `Total estimado: ${data.totalTexto}`
            ].join('\n');

            navigator.clipboard.writeText(resumen).then(() => {
                const btn = document.getElementById('btnCopiar');
                const original = btn.textContent;
                btn.textContent = '¡Resumen copiado!';
                setTimeout(() => { btn.textContent = original; }, 1800);
            });
        });

        calculateQuote();
    </script>
</body>
</html>