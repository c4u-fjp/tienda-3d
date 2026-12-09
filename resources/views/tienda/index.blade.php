<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print3d — Catálogo y recursos de una tienda de Ticul</title>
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
            max-width: 960px;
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
            gap: 14px;
            text-decoration: none;
            color: var(--text);
        }
        .brand-name { font-weight: 700; font-size: 1.1rem; }
        .brand-sub { color: var(--muted); font-size: 0.9rem; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav-link {
            text-decoration: none;
            color: var(--text);
            font-size: 0.95rem;
            font-weight: 500;
        }
        .nav-link:hover { text-decoration: underline; }

        /* Alertas */
        .alert {
            max-width: 960px;
            margin: 0 auto 24px;
            padding: 12px 16px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface);
            font-size: 0.92rem;
            font-weight: 500;
        }

        /* Hero / Imagen principal */
        .hero-img {
            width: 100%;
            max-height: 460px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
            margin: 0 auto 40px;
            background: #f3f4f6;
        }

        /* Bienvenida */
        .welcome {
            max-width: 680px;
            margin: 0 auto 32px;
        }
        .welcome h1 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 12px;
        }
        .welcome p { color: var(--muted); font-size: 1.05rem; }

        /* Carrusel */
        .carousel-section {
            max-width: 680px;
            margin: 0 auto 40px;
        }
        .carousel {
            position: relative;
            border-radius: 6px;
            overflow: hidden;
            background: #f3f4f6;
            aspect-ratio: 16 / 10;
        }
        .carousel-track {
            display: flex;
            height: 100%;
            transition: transform 0.35s ease;
        }
        .carousel-slide {
            min-width: 100%;
            height: 100%;
        }
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text);
            font-size: 18px;
            cursor: pointer;
            display: grid;
            place-items: center;
        }
        .carousel-btn:hover { background: #ffffff; }
        .carousel-btn.prev { left: 12px; }
        .carousel-btn.next { right: 12px; }
        .carousel-counter {
            margin-top: 8px;
            font-size: 0.9rem;
            color: var(--muted);
        }

        /* Botones de acción */
        .actions {
            max-width: 680px;
            margin: 0 auto 56px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        .actions-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
        }
        .btn-dark {
            background: var(--btn-bg);
            color: var(--btn-text);
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
            display: inline-block;
        }
        .btn-dark:hover { opacity: 0.88; }
        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--text);
            padding: 8px 14px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
        }
        .btn-outline:hover:not(:disabled) { background: #f3f4f6; }
        .btn-outline:disabled {
            border-color: #d1d5db;
            color: #9ca3af;
            cursor: not-allowed;
        }

        /* Grid de Stock (Firestore) */
        .section-block {
            margin: 0 auto 56px;
            padding-top: 32px;
            border-top: 1px solid var(--border);
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }
        .section-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
        }
        .section-header p {
            color: var(--muted);
            font-size: 0.95rem;
        }
        .stock-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
        }
        .product-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            background: var(--bg);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f3f4f6;
        }
        .product-body {
            padding: 16px;
        }
        .product-meta {
            font-size: 0.78rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }
        .product-title {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 6px;
        }
        .product-desc {
            color: var(--muted);
            font-size: 0.88rem;
        }
        .product-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .product-price {
            font-weight: 800;
            font-size: 1.05rem;
        }

        /* Pedido / Carrito */
        .order-box {
            max-width: 680px;
            margin: 0 auto 56px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            background: var(--surface);
        }
        .order-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
        }
        .order-form {
            margin-top: 18px;
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 10px;
        }
        @media (max-width: 640px) {
            .order-form { grid-template-columns: 1fr; }
        }
        .order-form input {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.92rem;
            background: #fff;
        }

        /* Pie de página */
        footer {
            border-top: 1px solid var(--border);
            padding: 20px 0 36px;
            color: var(--muted);
            font-size: 0.85rem;
        }
        .footer-inner {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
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
                    onerror="this.src='https://placehold.co/44x44/0f172a/ffffff?text=3D'"
                >
                <div>
                    <div class="brand-name">Print3d</div>
                    <div class="brand-sub">Catálogo y recursos de una tienda de Ticul</div>
                </div>
            </a>
            <div class="nav-links">
                <a href="{{ route('tienda.cotizar') }}" class="nav-link">Cotizador</a>
                <a href="#stock" class="nav-link">Stock</a>
                <a href="{{ route('tienda.reportes') }}" class="nav-link">Reportes</a>
                <a href="#acerca" class="nav-link">Acerca de Print3D</a>
            </div>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        <!-- Imagen principal -->
        <img
            src="{{ asset('img/bambulab.png') }}"
            alt="Impresora 3D Print3d"
            class="hero-img"
            onerror="this.src='https://placehold.co/960x440/f3f4f6/374151?text=Impresora+3D+Print3d'"
        >

        <section class="welcome">
            <h1>¡Bienvenido, maker!</h1>
            <p>Bienvenido a Print3d, en esta página podrás encontrar productos ya realizados en stock o cotizar tus propias piezas personalizadas.</p>
        </section>

        <!-- Carrusel de imágenes -->
        <section class="carousel-section" aria-label="Galería de productos 3D">
            <div class="carousel">
                <div class="carousel-track" id="carouselTrack">
                    @php
                        $galeria = [
                            ['img' => 'zorro.jpg', 'alt' => 'Llaveros articulados Print3d'],
                            ['img' => 'enderman.jpg', 'alt' => 'Modelo impreso en PLA multicolor'],
                            ['img' => 'snopy.jpg', 'alt' => 'Detalle de articulación impresa en 3D'],
                            ['img' => 'dragon.jpg', 'alt' => 'Colección de figuras Print3d'],
                            ['img' => 'principito.jpg', 'alt' => 'Pieza personalizada bajo pedido'],
                            ['img' => 'dumi.jpg', 'alt' => 'Acabado final en tienda Ticul'],
                        ];
                    @endphp

                    @foreach ($galeria as $index => $item)
                        <div class="carousel-slide">
                            <img
                                src="{{ asset('img/' . $item['img']) }}"
                                alt="{{ $item['alt'] }}"
                                onerror="this.src='https://placehold.co/680x425/e5e7eb/111827?text=Producto+3D+{{ $index + 1 }}'"
                            >
                        </div>
                    @endforeach
                </div>

                <button type="button" class="carousel-btn prev" id="prevBtn" aria-label="Anterior">&lsaquo;</button>
                <button type="button" class="carousel-btn next" id="nextBtn" aria-label="Siguiente">&rsaquo;</button>
            </div>
            <div class="carousel-counter" id="carouselCounter">1 / {{ count($galeria) }}</div>
        </section>

        <!-- Botones principales -->
        <section class="actions">
            <div class="actions-row">
                <a href="{{ route('tienda.cotizar') }}" class="btn-dark">Cotización</a>
                <a href="#stock" class="btn-dark">Stock</a>
                <a href="#acerca" class="btn-dark">Contáctanos</a>
            </div>
            <a href="{{ route('tienda.reportes') }}" class="btn-outline">Ver Reportes y Administración</a>
        </section>

        <!-- Resumen de Pedido / Carrito activo (si hay piezas agregadas) -->
        @php $carrito = session('carrito', []); $totalPedido = 0; @endphp
        @if(count($carrito) > 0)
            <section id="pedido" class="order-box">
                <h2 style="font-size: 1.2rem; margin-bottom: 12px;">Tu pedido actual</h2>
                @foreach($carrito as $item)
                    @php $sub = $item['precio'] * $item['cantidad']; $totalPedido += $sub; @endphp
                    <div class="order-row">
                        <span>{{ $item['nombre'] }} ({{ $item['material'] }}) × {{ $item['cantidad'] }}</span>
                        <strong>${{ number_format($sub, 2) }} MXN</strong>
                    </div>
                @endforeach
                <div class="order-row" style="border-bottom: none; font-size: 1.05rem;">
                    <span>Total a pagar</span>
                    <strong>${{ number_format($totalPedido, 2) }} MXN</strong>
                </div>

                <form action="{{ route('tienda.checkout') }}" method="POST" class="order-form">
                    @csrf
                    <input type="text" name="cliente_nombre" placeholder="Tu nombre completo" required>
                    <input type="text" name="cliente_contacto" placeholder="WhatsApp o correo" required>
                    <button type="submit" class="btn-dark">Confirmar compra</button>
                </form>
            </section>
        @endif

        <!-- Catálogo en Stock (Leído desde Cloud Firestore) -->
        <section id="stock" class="section-block">
            <div class="section-header">
                <div>
                    <h2>Productos en Stock</h2>
                    <p>Inventario disponible para compra inmediata en Ticul, Yucatán.</p>
                </div>
            </div>

            <div class="stock-grid">
                @foreach ($stockProductos as $producto)
                    @php
                        $stockDisp = (int) ($producto['stock'] ?? 0);
                        $imgSrc = isset($producto['imagen_url'])
                            ? $producto['imagen_url']
                            : asset('img/' . ($producto['imagen'] ?? 'zorro.jpg'));
                    @endphp
                    <article class="product-card">
                        <div>
                            <img
                                src="{{ $imgSrc }}"
                                alt="{{ $producto['nombre'] }}"
                                onerror="this.src='https://placehold.co/400x260/e5e7eb/111827?text=Print3d'"
                            >
                            <div class="product-body">
                                <div class="product-meta">
                                    {{ $producto['material'] ?? 'PLA' }} ·
                                    {{ $stockDisp > 0 ? "Disponibles: {$stockDisp}" : 'Sin stock' }}
                                </div>
                                <h3 class="product-title">{{ $producto['nombre'] }}</h3>
                                <p class="product-desc">{{ $producto['descripcion'] ?? '' }}</p>
                            </div>
                        </div>

                        <div class="product-footer">
                            <span class="product-price">${{ number_format($producto['precio'], 2) }} MXN</span>
                            <form action="{{ route('carrito.agregar') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $producto['id'] }}">
                                <input type="hidden" name="nombre" value="{{ $producto['nombre'] }}">
                                <input type="hidden" name="precio" value="{{ $producto['precio'] }}">
                                <input type="hidden" name="material" value="{{ $producto['material'] ?? 'PLA' }}">
                                <input type="hidden" name="stock" value="{{ $stockDisp }}">
                                <button type="submit" class="btn-outline" @disabled($stockDisp <= 0)>
                                    {{ $stockDisp > 0 ? '+ Agregar' : 'Agotado' }}
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Acerca de Print3D -->
        <section id="acerca" class="welcome" style="padding-top: 24px; border-top: 1px solid var(--border);">
            <h2 style="margin-bottom: 8px;">Acerca de Print3D</h2>
            <p style="margin-bottom: 16px;">Impresiones 3D funcionales, figuras articuladas y piezas personalizadas en Ticul, Yucatán.</p>
            <h4 style="margin-bottom: 4px;">Contacto</h4>
            <p>987 654 3210</p>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <span>Print3d · Ticul, Yucatán</span>
            <span>{{ date('Y') }}</span>
        </div>
    </footer>

    <script>
        const track = document.getElementById('carouselTrack');
        const slides = track.children;
        const counter = document.getElementById('carouselCounter');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        let currentIndex = 0;
        const total = slides.length;

        function updateCarousel() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            counter.textContent = `${currentIndex + 1} / ${total}`;
        }

        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + total) % total;
            updateCarousel();
        });

        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % total;
            updateCarousel();
        });
    </script>
</body>
</html>