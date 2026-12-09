<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vehiculo->marca }} {{ $vehiculo->modelo }} · {{ $vehiculo->identificacion }} | Stars Motors</title>
    <meta name="description" content="Historial de mantenimiento de {{ $vehiculo->marca }} {{ $vehiculo->modelo }} placa {{ $vehiculo->identificacion }} en Stars Motors.">
    <meta name="theme-color" content="#0a2540">

    <!-- Fuentes e iconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0a2540;         /* azul oscuro corporativo */
            --brand-2: #0072c5;       /* azul Stars Motors */
            --brand-3: #00a3e0;       /* azul claro acento */
            --ink: #1a2332;
            --muted: #6b7a8f;
            --bg: #f4f6fa;
            --line: #e3e8ef;
            --radius: 16px;
            --shadow-sm: 0 2px 8px rgba(10,37,64,.06);
            --shadow-md: 0 8px 24px rgba(10,37,64,.10);
            --shadow-lg: 0 20px 50px rgba(10,37,64,.18);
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
            background: linear-gradient(135deg, #0a2540 0%, #0a3556 55%, #0072c5 100%);
            color: #fff;
            overflow: hidden;
            isolation: isolate;
        }
        .hero::before {
            content: "";
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at top right, rgba(0,163,224,.35), transparent 55%),
                radial-gradient(ellipse at bottom left, rgba(0,114,197,.35), transparent 50%);
            z-index: -1;
        }
        .hero::after {
            content: "";
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 44px 44px;
            z-index: -1;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
        }

        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 22px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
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
        }

        .hero-main {
            padding: 60px 0 80px;
            text-align: center;
        }
        .placa-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.25);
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
            opacity: .75;
            max-width: 520px;
            margin: 0 auto 30px;
            font-weight: 400;
        }

        /* Tarjeta flotante de placa */
        .plate-card {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            background: #fff;
            color: var(--ink);
            padding: 18px 28px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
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
            color: var(--brand);
            line-height: 1;
        }

        .hero-meta {
            display: flex; justify-content: center; flex-wrap: wrap; gap: 14px;
        }
        .meta-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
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
            background: #fff;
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
            background: linear-gradient(180deg, #fafcff, #fff);
        }
        .surface-header h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--brand);
        }
        .surface-header .icon-badge {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand-2), var(--brand-3));
            color: #fff;
            display: grid; place-items: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(0,114,197,.3);
        }
        .surface-header .counter {
            margin-left: auto;
            background: #eaf4ff;
            color: var(--brand-2);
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
            filter: brightness(1.05);
        }
        .contact-btn i { font-size: 1.35rem; }
        .contact-btn small { display: block; font-weight: 400; font-size: .72rem; opacity: .85; margin-top: 1px; letter-spacing: 1px; }

        .btn-wa   { background: linear-gradient(135deg,#25D366,#128C7E); }
        .btn-ig   { background: linear-gradient(135deg,#f09433,#dc2743,#bc1888); }
        .btn-ub   { background: linear-gradient(135deg,#EA4335,#c5221f); }
        .btn-tel  { background: linear-gradient(135deg,var(--brand-2),var(--brand-3)); }
        .btn-web  { background: linear-gradient(135deg,var(--brand),#0a3556); }
        .btn-mail { background: linear-gradient(135deg,#6c5ce7,#4834d4); }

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
            color: var(--brand);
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
            background: #eaf4ff;
            color: var(--brand-2);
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
            background: linear-gradient(135deg, #eaf4ff, #d6eaff);
            color: var(--brand-2);
            border: 1px solid #c9e0ff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
        }
        .service-chip i { font-size: .85rem; }

        .products-box {
            background: #f8fafd;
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
            border-bottom: 1px dashed #e8eef5;
        }
        .products-box li:last-child { border-bottom: none; }
        .products-box li .qty {
            background: var(--brand);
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
            background: #f8fafd;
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
            content: "\eb97"; /* remix zoom icon code fallback */
            font-family: 'remixicon';
            position: absolute; inset: 0;
            display: grid; place-items: center;
            background: rgba(10,37,64,.55);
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
        }
        .other-veh:hover {
            border-color: var(--brand-2);
            background: #f5faff;
            transform: translateX(4px);
            color: var(--ink);
            box-shadow: var(--shadow-sm);
        }
        .other-veh:last-child { margin-bottom: 0; }
        .other-veh .veh-ico {
            width: 46px; height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #eaf4ff, #d6eaff);
            color: var(--brand-2);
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
            background: #eaf4ff;
            color: var(--brand-2);
            display: grid; place-items: center;
            font-size: 2rem;
        }
        .empty-state h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 6px;
        }

        /* Footer */
        .footer {
            background: var(--brand);
            color: rgba(255,255,255,.7);
            padding: 40px 0 30px;
            margin-top: 40px;
            text-align: center;
            font-size: .85rem;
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
            background: rgba(255,255,255,.08);
            color: #fff;
            display: grid; place-items: center;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background .2s;
        }
        .footer .social a:hover { background: var(--brand-3); }

        /* Toast */
        .toast-container { z-index: 99999; }

        /* Lightbox */
        .lightbox {
            position: fixed; inset: 0;
            background: rgba(10,37,64,.94);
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
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }
        .lightbox .close-lb {
            position: absolute; top: 24px; right: 30px;
            color: #fff; font-size: 2.5rem;
            cursor: pointer; line-height: 1;
            background: rgba(255,255,255,.12);
            width: 44px; height: 44px;
            border-radius: 50%;
            display: grid; place-items: center;
        }
    </style>
</head>
<body>

<!-- ================= HERO ================= -->
<header class="hero">
    <div class="container">
        <div class="topbar">
            <div class="brand-logo">
                <i class="ri-steering-2-line"></i>
                <div>
                    STARS MOTORS
                    <small>SERVICIO AUTOMOTRIZ</small>
                </div>
            </div>
            <a href="https://starsmotors.com.ve/" class="btn btn-outline-light">
                <i class="ri-arrow-left-line"></i> Volver al sitio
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
                    <div>
                        WhatsApp
                        <small>Respuesta inmediata</small>
                    </div>
                </a>
                <a href="https://www.instagram.com/startmotors" target="_blank" class="contact-btn btn-ig">
                    <i class="ri-instagram-line"></i>
                    <div>
                        Instagram
                        <small>@startmotors</small>
                    </div>
                </a>
                <a href="https://www.google.com/maps/place/STARS+MOTORS/@7.7691361,-72.2358138,17z/data=!3m1!4b1!4m6!3m5!1s0x8e666d7feba1142f:0xf6bf36dd8f94bb4f!8m2!3d7.7691361!4d-72.2358138!16s%2Fg%2F11pcv8glh1?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="contact-btn btn-ub">
                    <i class="ri-map-pin-2-line"></i>
                    <div>
                        Ubicación
                        <small>Ver en el mapa</small>
                    </div>
                </a>
                <a href="https://www.tiktok.com/@starsmotors" class="contact-btn btn-tel">
                    <i class="bi bi-tiktok"></i>
                    <div>
                        TikTok
                        <small>+58 424-748-7469</small>
                    </div>
                </a>
                <a href="https://www.facebook.com/STARSMOTORSVE/?ref=_xav_ig_profile_page_web" class="contact-btn btn-web">
                    <i class="ri-global-line"></i>
                    <div>
                        Facebook
                        <small>https://www.facebook.com/STARSMOTORSVE</small>
                    </div>
                </a>
                <a href="https://www.instagram.com/starsmotorsve" class="contact-btn btn-mail">
                    <i class="bi bi-instagram"></i>
                    <div>
                        Instagram
                        <small>@starsmotorsve</small>
                    </div>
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
                <div class="info-cell">
                    <small>Placa</small>
                    <strong>{{ $vehiculo->identificacion }}</strong>
                </div>
                <div class="info-cell">
                    <small>Serial motor</small>
                    <strong>{{ $vehiculo->serialmotor ?? '—' }}</strong>
                </div>
                <div class="info-cell">
                    <small>Serial chasis</small>
                    <strong>{{ $vehiculo->serialchasis ?? '—' }}</strong>
                </div>
                @if($cliente)
                    <div class="info-cell">
                        <small>Propietario</small>
                        <strong>{{ $cliente->descrip }}</strong>
                    </div>
                @endif
            </div>

            @if($vehiculo->observaciones)
                <div class="products-box" style="background:#fffbeb;border-color:#fde68a;">
                    <h6 style="color:#92400e;"><i class="ri-alert-line"></i> Observaciones</h6>
                    <p style="margin:0;font-size:.88rem;color:#78350f;">{{ $vehiculo->observaciones }}</p>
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
                                        <span class="qty">× {{ number_format($p->cantidad, 2) }}</span>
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
            <i class="ri-steering-2-line"></i> STARS MOTORS
        </div>
        <p style="margin:0;">Servicio automotriz de confianza</p>
        <div class="social">
            <a href="https://www.instagram.com/startmotors" target="_blank" title="Instagram"><i class="ri-instagram-line"></i></a>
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
