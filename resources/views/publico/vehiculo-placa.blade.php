<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vehiculo->marca }} {{ $vehiculo->modelo }} · {{ $vehiculo->identificacion }} | Stars Motors</title>
    <meta name="description" content="Historial de mantenimiento de {{ $vehiculo->marca }} {{ $vehiculo->modelo }} placa {{ $vehiculo->identificacion }} en Stars Motors.">
    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Stars Motors">
    <meta property="og:title" content="{{ $vehiculo->marca }} {{ $vehiculo->modelo }} · {{ $vehiculo->identificacion }} | Stars Motors">
    <meta property="og:description" content="Historial de mantenimiento de {{ $vehiculo->marca }} {{ $vehiculo->modelo }} placa {{ $vehiculo->identificacion }} en Stars Motors.">
    <meta property="og:image" content="https://starsmotors.com.ve/img/starsblk.png">
    <meta property="og:image:secure_url" content="https://starsmotors.com.ve/img/starsblk.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Stars Motors">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="es_VE">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $vehiculo->marca }} {{ $vehiculo->modelo }} · {{ $vehiculo->identificacion }} | Stars Motors">
    <meta name="twitter:description" content="Historial de mantenimiento de {{ $vehiculo->marca }} {{ $vehiculo->modelo }} placa {{ $vehiculo->identificacion }} en Stars Motors.">
    <meta name="twitter:image" content="https://starsmotors.com.ve/img/starsblk.png">

    <meta name="theme-color" content="#000000">

    <!-- Fuentes e iconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0a2540;
            --brand-2: #0072c5;
            --brand-3: #00a3e0;
            --brand-red: #c8102e;
            --ink: #eaeef4;
            --muted: #8a97a8;
            --bg: #000000;
            --surface: #0d0f12;
            --surface-2: #14171c;
            --line: #232830;
            --line-soft: #1a1e24;
            --radius: 16px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,.4);
            --shadow-md: 0 8px 24px rgba(0,0,0,.55);
            --shadow-lg: 0 20px 50px rgba(0,0,0,.75);
        }

        * { box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }

        h1, h2, h3, h4, h5, h6, .display {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -.01em;
        }

        /* ============ HERO ============ */
        .hero {
            position: relative;
            background: linear-gradient(135deg, #000000 0%, #060a0e 55%, #0a0f16 100%);
            color: #fff;
            overflow: hidden;
            isolation: isolate;
        }
        .hero::before {
            content: "";
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at top right, rgba(0,163,224,.18), transparent 55%),
                radial-gradient(ellipse at bottom left, rgba(200,16,46,.15), transparent 50%);
            z-index: -1;
        }
        .hero::after {
            content: "";
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 44px 44px;
            z-index: -1;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
        }

        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 22px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .brand-logo {
            display: flex; align-items: center; gap: 12px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 1.15rem;
        }
        .brand-logo i { font-size: 1.6rem; color: var(--brand-3); }
        .brand-logo small {
            display: block;
            font-weight: 500;
            letter-spacing: 4px;
            font-size: .6rem;
            opacity: .7;
            margin-top: 2px;
        }
        .topbar .btn-outline-light {
            border-radius: 999px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: .85rem;
            border-width: 1.5px;
            border-color: rgba(255,255,255,.25);
            color: #fff;
        }
        .topbar .btn-outline-light:hover {
            background: var(--brand-red);
            border-color: var(--brand-red);
        }

        .hero-main {
            padding: 60px 0 80px;
            text-align: center;
        }
        .placa-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.15);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: .78rem;
            letter-spacing: 4px;
            font-weight: 700;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            margin-bottom: 22px;
        }
        .placa-chip i { color: var(--brand-3); }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.1;
            margin: 0 0 10px;
        }
        .hero-title span { color: #7fd3ff; }

        .hero-subtitle {
            font-size: 1rem;
            color: var(--muted);
            max-width: 520px;
            margin: 0 auto 30px;
            font-weight: 400;
        }

        /* Tarjeta flotante de placa */
        .plate-card {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            background: var(--surface-2);
            color: var(--ink);
            padding: 18px 28px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--line);
            margin-bottom: 36px;
        }
        .plate-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--brand-2), var(--brand-3));
            color: #fff;
            display: grid; place-items: center;
            font-size: 1.7rem;
        }
        .plate-text { text-align: left; }
        .plate-text small {
            display: block;
            font-size: .7rem;
            color: var(--muted);
            letter-spacing: 3px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .plate-text strong {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            letter-spacing: 3px;
            color: #fff;
            line-height: 1;
        }

        .hero-meta {
            display: flex; justify-content: center; flex-wrap: wrap; gap: 14px;
        }
        .meta-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.12);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 500;
            backdrop-filter: blur(6px);
        }
        .meta-pill i { color: var(--brand-3); font-size: 1rem; }

        /* ============ MAIN ============ */
        .main-wrap {
            max-width: 980px;
            margin: -50px auto 0;
            padding: 0 16px 60px;
            position: relative;
            z-index: 2;
        }

        .surface {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 26px;
            border: 1px solid var(--line);
        }

        .surface-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 26px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, #14171c, #0d0f12);
        }
        .surface-header h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #fff;
        }
        .surface-header .icon-badge {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand-2), var(--brand-3));
            color: #fff;
            display: grid; place-items: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(0,114,197,.35);
        }
        .surface-header .counter {
            margin-left: auto;
            background: rgba(0,163,224,.15);
            color: var(--brand-3);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
        }

        .surface-body { padding: 26px; }

        /* Contacto estilo link.bio */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        @media (max-width: 560px) {
            .contact-grid { grid-template-columns: 1fr; }
        }
        .contact-btn {
            display: flex; align-items: center; gap: 12px;
            padding: 16px 18px;
            border-radius: 12px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
            transition: transform .18s, box-shadow .18s, filter .18s;
            border: none;
            box-shadow: var(--shadow-sm);
        }
        .contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: #fff;
            filter: brightness(1.1);
        }
        .contact-btn i { font-size: 1.35rem; }
        .contact-btn small { display: block; font-weight: 400; font-size: .72rem; opacity: .85; margin-top: 1px; letter-spacing: 1px; }

        .btn-wa   { background: linear-gradient(135deg,#25D366,#128C7E); }
        .btn-ig   { background: linear-gradient(135deg,#f09433,#dc2743,#bc1888); }
        .btn-ub   { background: linear-gradient(135deg,#EA4335,#c5221f); }
        .btn-tel  { background: linear-gradient(135deg,var(--brand-2),var(--brand-3)); }
        .btn-web  { background: linear-gradient(135deg,var(--brand),#0a3556); }
        .btn-tt {
            background: linear-gradient(135deg, #000000 0%, #000000 40%, #25F4EE 75%, #FE2C55 100%);
        }

        /* Mantenimientos timeline */
        .mant-item {
            padding: 24px 0;
            border-bottom: 1px dashed var(--line);
        }
        .mant-item:last-child { border-bottom: none; padding-bottom: 0; }
        .mant-item:first-child { padding-top: 0; }

        .mant-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }
        .mant-date {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            color: #fff;
        }
        .mant-date .dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--brand-3);
            box-shadow: 0 0 0 4px rgba(0,163,224,.18);
        }
        .mant-date small {
            display: block;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: .72rem;
            color: var(--muted);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .km-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,163,224,.15);
            color: var(--brand-3);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
        }

        .services-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .service-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,114,197,.12);
            color: #7fd3ff;
            border: 1px solid rgba(0,114,197,.3);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
        }
        .service-chip i { font-size: .85rem; }

        .products-box {
            background: var(--surface-2);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .products-box h6 {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--muted);
            font-weight: 700;
            margin: 0 0 10px;
        }
        .products-box ul {
            list-style: none;
            padding: 0; margin: 0;
        }
        .products-box li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: .86rem;
            border-bottom: 1px dashed var(--line-soft);
        }
        .products-box li:last-child { border-bottom: none; }
        .products-box li .qty {
            background: var(--brand-red);
            color: #fff;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
            gap: 10px;
            margin-bottom: 14px;
        }
        .info-cell {
            background: var(--surface-2);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 14px;
        }
        .info-cell small {
            display: block;
            font-size: .68rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 3px;
        }
        .info-cell strong { font-size: .9rem; color: var(--ink); }

        /* Fotos */
        .foto-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-top: 14px;
        }
        .foto-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid var(--line);
        }
        .foto-item img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .3s;
        }
        .foto-item:hover img { transform: scale(1.08); }
        .foto-item::after {
            content: "\eb97";
            font-family: 'remixicon';
            position: absolute; inset: 0;
            display: grid; place-items: center;
            background: rgba(0,0,0,.65);
            color: #fff;
            font-size: 1.5rem;
            opacity: 0;
            transition: opacity .2s;
        }
        .foto-item:hover::after { opacity: 1; }

        /* Otros vehículos */
        .other-veh {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            text-decoration: none;
            color: var(--ink);
            transition: all .18s;
            margin-bottom: 10px;
            background: var(--surface-2);
        }
        .other-veh:hover {
            border-color: var(--brand-2);
            background: #161b22;
            transform: translateX(4px);
            color: var(--ink);
            box-shadow: var(--shadow-sm);
        }
        .other-veh:last-child { margin-bottom: 0; }
        .other-veh .veh-ico {
            width: 46px; height: 46px;
            border-radius: 12px;
            background: rgba(0,114,197,.15);
            color: var(--brand-3);
            display: grid; place-items: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .other-veh .veh-data { flex-grow: 1; min-width: 0; }
        .other-veh .veh-data strong {
            display: block;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            color: #fff;
        }
        .other-veh .veh-data small { color: var(--muted); font-size: .8rem; }
        .other-veh .arrow { color: var(--muted); font-size: 1.2rem; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--muted);
        }
        .empty-state .ico {
            width: 80px; height: 80px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: rgba(0,114,197,.12);
            color: var(--brand-3);
            display: grid; place-items: center;
            font-size: 2rem;
        }
        .empty-state h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        /* Footer */
        .footer {
            background: #000;
            color: var(--muted);
            padding: 40px 0 30px;
            margin-top: 40px;
            text-align: center;
            font-size: .85rem;
            border-top: 1px solid var(--line);
        }
        .footer .logo-footer {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            letter-spacing: 3px;
            color: #fff;
            font-size: 1rem;
            margin-bottom: 8px;
        }
        .footer .logo-footer i { color: var(--brand-3); margin-right: 8px; }
        .footer .social {
            display: flex; justify-content: center; gap: 12px;
            margin: 16px 0;
        }
        .footer .social a {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            color: #fff;
            display: grid; place-items: center;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background .2s;
        }
        .footer .social a:hover { background: var(--brand-red); }

        /* Toast */
        .toast-container { z-index: 99999; }

        /* Lightbox */
        .lightbox {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.96);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .lightbox.active { display: flex; }
        .lightbox img {
            max-width: 95%;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,.8);
        }
        .lightbox .close-lb {
            position: absolute; top: 24px; right: 30px;
            color: #fff; font-size: 2.5rem;
            cursor: pointer; line-height: 1;
            background: rgba(255,255,255,.1);
            width: 44px; height: 44px;
            border-radius: 50%;
            display: grid; place-items: center;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        /* Celda que ocupa 2 columnas (ej. propietario) */
        .info-cell-wide {
            grid-column: span 2;
        }

        /* En móvil: forzar 2 columnas y que el propietario abarque las 2 */
        @media (max-width: 560px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .info-cell-wide {
                grid-column: 1 / -1; /* 1 a la última columna = todo el ancho */
            }
            .info-cell {
                padding: 8px 10px;
            }
            .info-cell strong {
                font-size: .82rem;
                word-break: break-word;
            }
        }
    </style>
</head>
<body>

<!-- ================= HERO ================= -->
<header class="hero">
    <div class="container">
        <div class="topbar">
            <div class="brand-logo">
                <img src="https://starsmotors.com.ve/img/logopng.png" width="100%">
            </div>
            <a href="https://starsmotors.com.ve/" class="btn btn-outline-light">
                <i class="ri-arrow-left-line"></i> starsmotors.com.ve
            </a>
        </div>

        <div class="hero-main">
            <div class="placa-chip">
                <i class="ri-shield-check-line"></i>
                Vehículo verificado
            </div>

            <h1 class="hero-title">
                {{ $vehiculo->marca }} {{ $vehiculo->modelo }}
                @if($vehiculo->year)
                    <br><span>{{ $vehiculo->year }}</span>
                @endif
            </h1>
            <p class="hero-subtitle">
                Historial de mantenimiento oficial, servicios realizados y próximas recomendaciones.
            </p>

            <div class="plate-card">
                <div class="plate-icon"><i class="ri-road-map-line"></i></div>
                <div class="plate-text">
                    <small>Placa</small>
                    <strong>{{ $vehiculo->identificacion }}</strong>
                </div>
            </div>

            <div class="hero-meta">
                <div class="meta-pill">
                    <i class="ri-tools-line"></i>
                    {{ $mantenimientos->count() }} mantenimiento(s)
                </div>
                @if($vehiculo->tipo)
                    <div class="meta-pill">
                        <i class="ri-car-line"></i>
                        {{ $vehiculo->tipo->tipo }}
                    </div>
                @endif
                @if($cliente)
                    <div class="meta-pill">
                        <i class="ri-user-line"></i>
                        {{ $cliente->descrip }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</header>

<!-- ================= MAIN ================= -->
<main class="main-wrap">

    <!-- ===== CONTACTO ===== -->
    <section class="surface">
        <div class="surface-header">
            <div class="icon-badge"><i class="ri-customer-service-2-line"></i></div>
            <h3>Contáctanos</h3>
        </div>
        <div class="surface-body">
            <div class="contact-grid">
                <a href="https://wa.me/584247329670" target="_blank" class="contact-btn btn-wa">
                    <i class="ri-whatsapp-line"></i>
                    <div>WhatsApp<small>Respuesta inmediata</small></div>
                </a>
                <a href="https://www.instagram.com/starsmotorsve" target="_blank" class="contact-btn btn-ig">
                    <i class="ri-instagram-line"></i>
                    <div>Instagram<small>@starsmotorsve</small></div>
                </a>
                <a href="https://www.tiktok.com/@starsmotors" class="contact-btn btn-tt">
                    <i class="ri-tiktok-line"></i>
                    <div>TikTok<small>@starsmotors</small></div>
                </a>
                <a href="https://www.facebook.com/STARSMOTORSVE" class="contact-btn btn-web">
                    <i class="ri-global-line"></i>
                    <div>Facebook<small>@STARSMOTORSVE</small></div>
                </a>
                <a href="https://www.google.com/maps/place/STARS+MOTORS/@7.7691361,-72.2358138,17z/data=!3m1!4b1!4m6!3m5!1s0x8e666d7feba1142f:0xf6bf36dd8f94bb4f!8m2!3d7.7691361!4d-72.2358138!16s%2Fg%2F11pcv8glh1?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="contact-btn btn-ub">
                    <i class="ri-map-pin-2-line"></i>
                    <div>Ubicación<small>Ver en el mapa</small></div>
                </a>
                <a href="tel:+584247329670" class="contact-btn btn-tel">
                    <i class="ri-phone-line"></i>
                    <div>Llamar<small>+58 0424-732 96 70</small></div>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== DATOS DEL VEHÍCULO ===== -->
    <section class="surface">
        <div class="surface-header">
            <div class="icon-badge"><i class="ri-information-line"></i></div>
            <h3>Datos del vehículo</h3>
        </div>
        <div class="surface-body">
            <div class="info-grid">
                <div class="info-cell">
                    <small>Marca</small>
                    <strong>{{ $vehiculo->marca }}</strong>
                </div>
                <div class="info-cell">
                    <small>Modelo</small>
                    <strong>{{ $vehiculo->modelo }}</strong>
                </div>
                <div class="info-cell">
                    <small>Año</small>
                    <strong>{{ $vehiculo->year ?? 'No registrado' }}</strong>
                </div>
                <div class="info-cell">
                    <small>Tipo</small>
                    <strong>{{ $vehiculo->tipo->tipo ?? 'N/A' }}</strong>
                </div>

                @if($cliente)
                    <div class="info-cell info-cell-wide">
                        <small>Propietario</small>
                        <strong>{{ $cliente->descrip }}</strong>
                    </div>
                @endif
            </div>

            @if($vehiculo->observaciones)
                <div class="products-box" style="background:#1a1408;border-color:#3d2e0a;">
                    <h6 style="color:#fbbf24;"><i class="ri-alert-line"></i> Observaciones</h6>
                    <p style="margin:0;font-size:.88rem;color:#fde68a;">{{ $vehiculo->observaciones }}</p>
                </div>
            @endif
        </div>
    </section>

    <!-- ===== MANTENIMIENTOS ===== -->
    <section class="surface">
        <div class="surface-header">
            <div class="icon-badge"><i class="ri-history-line"></i></div>
            <h3>Historial de mantenimientos</h3>
            <span class="counter">{{ $mantenimientos->count() }}</span>
        </div>
        <div class="surface-body">
            @forelse($mantenimientos as $m)
                <div class="mant-item">
                    <div class="mant-head">
                        <div class="mant-date">
                            <span class="dot"></span>
                            <div>
                                {{ $m->fechaformat }}
                                <small>{{ $m->horaformated ?? $m->hora_mantenimiento }}</small>
                            </div>
                        </div>
                        @if($m->kilometraje)
                            <span class="km-pill">
                                <i class="ri-speed-up-line"></i>
                                {{ number_format($m->kilometraje, 0, ',', '.') }} km
                            </span>
                        @endif
                    </div>

                    @if($m->tipos && $m->tipos->count() > 0)
                        <div class="services-row">
                            @foreach($m->tipos as $t)
                                <span class="service-chip">
                                    <i class="ri-tools-fill"></i>
                                    @switch($t->tipo)
                                        @case('cambio_aceite') Cambio de aceite @break
                                        @case('cambio_filtro_aceite') Filtro de aceite @break
                                        @case('cambio_filtro_gasolina') Filtro de gasolina @break
                                        @case('cambio_filtro_aire') Filtro de aire @break
                                        @case('mantenimiento_inyectores') Inyectores @break
                                        @case('bateria') Batería @break
                                        @default {{ $t->tipo }}
                                    @endswitch
                                    @if($t->descripcion) · {{ $t->descripcion }} @endif
                                </span>
                            @endforeach
                        </div>
                    @endif

                    @if($m->productos && $m->productos->count() > 0)
                        <div class="products-box">
                            <h6><i class="ri-oil-line"></i> Productos utilizados</h6>
                            <ul>
                                @foreach($m->productos as $p)
                                    <li>
                                        <div>
                                            {{ $p->descripcion }}
                                            @if($p->referencia)
                                                <small style="color:var(--muted);"> · Ref {{ $p->referencia }}</small>
                                            @endif
                                        </div>
                                        <span class="qty">×{{($p->cantidad + 0)}}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="info-grid">
                        @if($m->vendedor)
                            <div class="info-cell">
                                <small><i class="ri-user-star-line"></i> Atendido por</small>
                                <strong>{{ $m->vendedor->descrip }}</strong>
                            </div>
                        @endif
                        @if($m->proximo_mantenimiento || $m->proximo_kilometraje)
                            <div class="info-cell">
                                <small><i class="ri-calendar-check-line"></i> Próximo sugerido</small>
                                <strong>
                                    @if($m->proximo_mantenimiento) {{ $m->proximo_mantenimiento->format('d/m/Y') }} @endif
                                    @if($m->proximo_mantenimiento && $m->proximo_kilometraje) · @endif
                                    @if($m->proximo_kilometraje) {{ number_format($m->proximo_kilometraje, 0, ',', '.') }} km @endif
                                </strong>
                            </div>
                        @endif
                    </div>

                    @if($m->observaciones)
                        <p style="margin:8px 0 0;font-size:.88rem;color:var(--muted);">
                            <i class="ri-chat-quote-line"></i> {{ $m->observaciones }}
                        </p>
                    @endif

                    @if($m->fotos && $m->fotos->count() > 0)
                        <div class="foto-grid">
                            @foreach($m->fotos as $foto)
                                <div class="foto-item" onclick="abrirLightbox('{{ asset($foto->ruta_foto) }}')">
                                    <img src="{{ asset($foto->ruta_foto) }}" alt="Foto de mantenimiento">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <div class="ico"><i class="ri-tools-line"></i></div>
                    <h5>Sin mantenimientos registrados</h5>
                    <p style="margin:0;">Este vehículo aún no tiene servicios registrados en nuestro sistema.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- ===== OTROS VEHÍCULOS ===== -->
    @if($otrosVehiculos->count() > 0)
        <section class="surface">
            <div class="surface-header">
                <div class="icon-badge"><i class="ri-car-line"></i></div>
                <h3>Otros vehículos</h3>
                <span class="counter">{{ $otrosVehiculos->count() }}</span>
            </div>
            <div class="surface-body">
                @foreach($otrosVehiculos as $ov)
                    <a href="{{ route('cliente.vehiculo.placa', $ov->identificacion) }}" class="other-veh">
                        <div class="veh-ico"><i class="ri-car-line"></i></div>
                        <div class="veh-data">
                            <strong>{{ $ov->marca }} {{ $ov->modelo }}</strong>
                            <small>
                                {{ $ov->identificacion }} · {{ $ov->tipo->tipo ?? 'N/A' }}
                                @if($ov->year) · {{ $ov->year }} @endif
                            </small>
                        </div>
                        <i class="ri-arrow-right-line arrow"></i>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</main>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="container">
        <div class="logo-footer">
            <img src="https://starsmotors.com.ve/img/logopng.png"  style="max-width: 125px;">
        </div>
        <div class="social">
            <a href="https://www.instagram.com/starsmotorsve" target="_blank" title="Instagram"><i class="ri-instagram-line"></i></a>
            <a href="https://wa.me/584247329670" target="_blank" title="WhatsApp"><i class="ri-whatsapp-line"></i></a>
            <a href="https://starsmotors.com.ve/" target="_blank" title="Web"><i class="ri-global-line"></i></a>
        </div>
        <small>© {{ date('Y') }} Stars Motors · Todos los derechos reservados</small>
    </div>
</footer>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="cerrarLightbox()">
    <span class="close-lb">&times;</span>
    <img src="" alt="Foto">
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function abrirLightbox(src) {
        const lb = document.getElementById('lightbox');
        lb.querySelector('img').src = src;
        lb.classList.add('active');
    }
    function cerrarLightbox() {
        document.getElementById('lightbox').classList.remove('active');
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') cerrarLightbox();
    });
</script>
</body>
</html>
