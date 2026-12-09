<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vehiculo->marca }} {{ $vehiculo->modelo }} ({{ $vehiculo->identificacion }}) - Stars Motors</title>
    <meta name="description" content="Historial de mantenimiento de {{ $vehiculo->marca }} {{ $vehiculo->modelo }} placa {{ $vehiculo->identificacion }}">

    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0072c5;
            --brand-dark: #005a9e;
            --pastel-blue: #e6f3ff;
        }
        body {
            background: #f5f7fa;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .brand-header {
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            color: white;
            padding: 18px 0;
        }
        .brand-header .logo { font-weight: 800; letter-spacing: 1px; }
        .placa-badge {
            display: inline-block;
            background: #fff;
            color: var(--brand);
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 3px;
            padding: 8px 22px;
            border-radius: 8px;
            border: 3px solid var(--brand);
            box-shadow: 0 4px 12px rgba(0,114,197,.25);
        }
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            margin-bottom: 18px;
        }
        .card-header-brand {
            background: var(--pastel-blue);
            border-left: 4px solid var(--brand);
            border-radius: 14px 14px 0 0 !important;
            font-weight: 600;
            color: var(--brand-dark);
        }
        .service-pill {
            display: inline-block;
            background: var(--pastel-blue);
            color: var(--brand-dark);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .82rem;
            margin: 2px;
        }
        .foto-thumb {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: transform .2s;
        }
        .foto-thumb:hover { transform: scale(1.03); }

        /* Botones de contacto tipo link.bio */
        .contacto-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            color: white;
            margin-bottom: 10px;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
        }
        .contacto-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,.18);
            color: white;
        }
        .btn-whatsapp { background: #25D366; }
        .btn-instagram { background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); }
        .btn-ubicacion { background: #EA4335; }
        .btn-telefono { background: var(--brand); }
        .btn-web { background: #333; }

        .vehiculo-otro {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 10px;
            background: #f8fafc;
            margin-bottom: 8px;
            text-decoration: none;
            color: inherit;
            transition: background .2s;
        }
        .vehiculo-otro:hover { background: var(--pastel-blue); color: inherit; }

        .timeline-mant {
            border-left: 3px solid var(--brand);
            padding-left: 16px;
            margin-bottom: 22px;
            position: relative;
        }
        .timeline-mant::before {
            content: '';
            position: absolute;
            left: -9px;
            top: 4px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: var(--brand);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--brand);
        }
        .badge-km {
            background: var(--brand);
            color: white;
            font-size: .8rem;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .lightbox img { max-width: 95%; max-height: 90vh; border-radius: 8px; }
        .lightbox .close-lb {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 2.5rem;
            cursor: pointer;
            line-height: 1;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #8898aa;
        }
        .empty-state i { font-size: 3rem; color: #ccc; }
    </style>
</head>
<body>

<!-- Header -->
<header class="brand-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="logo fs-4">
                <i class="ri-steering-2-line"></i> STARS MOTORS
            </div>
            <div>
                <a href="https://starsmotors.com.ve/" class="btn btn-light btn-sm">
                    <i class="ri-home-line"></i> Ir al sitio
                </a>
            </div>
        </div>
    </div>
</header>

<main class="container py-4" style="max-width: 900px;">

    <!-- ===== TARJETA DEL VEHÍCULO ===== -->
    <div class="card text-center">
        <div class="card-body py-4">
            @if($vehiculo->foto_vehiculo)
                <img src="{{ asset($vehiculo->foto_vehiculo) }}"
                     alt="{{ $vehiculo->identificacion }}"
                     style="max-width: 220px; max-height: 160px; object-fit: cover; border-radius: 12px; margin-bottom: 12px;">
            @else
                <div style="font-size: 3.5rem; color: var(--brand);">
                    <i class="ri-car-line"></i>
                </div>
            @endif

            <div class="placa-badge mb-2">{{ $vehiculo->identificacion }}</div>

            <h2 class="h4 mb-1">
                {{ $vehiculo->marca }} {{ $vehiculo->modelo }}
                @if($vehiculo->year) <span class="text-muted">({{ $vehiculo->year }})</span> @endif
            </h2>
            <p class="text-muted mb-2">{{ $vehiculo->tipo->tipo ?? 'Vehículo' }}</p>

            @if($cliente)
                <p class="mb-0">
                    <i class="ri-user-line"></i> <strong>{{ $cliente->descrip }}</strong>
                    @if($cliente->id3) <span class="text-muted">· {{ $cliente->id3 }}</span> @endif
                </p>
            @endif

            <div class="mt-3">
                <span class="badge bg-primary">
                    <i class="ri-tools-line"></i> {{ $mantenimientos->count() }} mantenimiento(s)
                </span>
            </div>
        </div>
    </div>

    <!-- ===== CONTACTO (estilo link.bio) ===== -->
    <div class="card">
        <div class="card-header card-header-brand">
            <i class="ri-customer-service-2-line"></i> Contáctanos
        </div>
        <div class="card-body">
            <a href="https://wa.me/584247487469" target="_blank" class="contacto-btn btn-whatsapp">
                <i class="ri-whatsapp-line fs-5"></i> WhatsApp
            </a>
            <a href="https://www.instagram.com/startmotors" target="_blank" class="contacto-btn btn-instagram">
                <i class="ri-instagram-line fs-5"></i> Instagram
            </a>
            <a href="https://maps.app.goo.gl/" target="_blank" class="contacto-btn btn-ubicacion">
                <i class="ri-map-pin-line fs-5"></i> Ubicación
            </a>
            <a href="tel:+584247487469" class="contacto-btn btn-telefono">
                <i class="ri-phone-line fs-5"></i> Llamar
            </a>
            <a href="https://starsmotors.com.ve/" class="contacto-btn btn-web">
                <i class="ri-global-line fs-5"></i> Sitio web
            </a>
        </div>
    </div>

    <!-- ===== MANTENIMIENTOS ===== -->
    <div class="card">
        <div class="card-header card-header-brand">
            <i class="ri-history-line"></i> Historial de Mantenimientos
        </div>
        <div class="card-body">
            @forelse($mantenimientos as $m)
                <div class="timeline-mant">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <h6 class="mb-0">
                            <i class="ri-calendar-line"></i>
                            {{ $m->fechaformat }}
                            @if($m->horaformated) · {{ $m->horaformated }} @endif
                        </h6>
                        @if($m->kilometraje)
                            <span class="badge-km">{{ number_format($m->kilometraje, 0, ',', '.') }} km</span>
                        @endif
                    </div>

                    <!-- Servicios -->
                    @if($m->tipos && $m->tipos->count() > 0)
                        <div class="mb-2">
                            @foreach($m->tipos as $t)
                                <span class="service-pill">
                                    🔧
                                    @switch($t->tipo)
                                        @case('cambio_aceite') Cambio de Aceite @break
                                        @case('cambio_filtro_aceite') Filtro de Aceite @break
                                        @case('cambio_filtro_gasolina') Filtro de Gasolina @break
                                        @case('cambio_filtro_aire') Filtro de Aire @break
                                        @case('mantenimiento_inyectores') Inyectores @break
                                        @case('bateria') Batería @break
                                        @default {{ $t->tipo }}
                                    @endswitch
                                    @if($t->descripcion) ({{ $t->descripcion }}) @endif
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <!-- Productos -->
                    @if($m->productos && $m->productos->count() > 0)
                        <div class="mb-2">
                            <small class="text-muted d-block mb-1"><strong>Productos utilizados:</strong></small>
                            <ul class="mb-0 ps-3">
                                @foreach($m->productos as $p)
                                    <li>
                                        <small>
                                            {{ $p->descripcion }}
                                            @if($p->referencia) (Ref: {{ $p->referencia }}) @endif
                                            × {{ number_format($p->cantidad, 2) }}
                                        </small>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Atendido por -->
                    @if($m->vendedor)
                        <p class="mb-1 small"><strong>Atendido por:</strong> {{ $m->vendedor->descrip }}</p>
                    @endif

                    <!-- Observaciones -->
                    @if($m->observaciones)
                        <p class="mb-1 small"><strong>Observaciones:</strong> {{ $m->observaciones }}</p>
                    @endif

                    <!-- Próximo -->
                    @if($m->proximo_mantenimiento || $m->proximo_kilometraje)
                        <p class="mb-1 small">
                            <strong>Próximo mantenimiento sugerido:</strong>
                            @if($m->proximo_mantenimiento) 📅 {{ $m->proximo_mantenimiento->format('d/m/Y') }} @endif
                            @if($m->proximo_kilometraje) 🔧 {{ number_format($m->proximo_kilometraje, 0, ',', '.') }} km @endif
                        </p>
                    @endif

                    <!-- Fotos -->
                    @if($m->fotos && $m->fotos->count() > 0)
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">
                                <i class="ri-camera-line"></i> Fotos del servicio ({{ $m->fotos->count() }})
                            </small>
                            <div class="row g-2">
                                @foreach($m->fotos as $foto)
                                    <div class="col-4 col-md-3">
                                        <img src="{{ asset($foto->ruta_foto) }}"
                                             alt="{{ $foto->tipo_evidencia }}"
                                             class="foto-thumb"
                                             onclick="abrirLightbox(this.src)">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <i class="ri-inbox-line"></i>
                    <p class="mt-2 mb-0">Este vehículo aún no tiene mantenimientos registrados.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ===== OTROS VEHÍCULOS DEL PROPIETARIO ===== -->
    @if($otrosVehiculos->count() > 0)
        <div class="card">
            <div class="card-header card-header-brand">
                <i class="ri-car-line"></i> Otros vehículos de {{ $cliente->descrip ?? 'este cliente' }}
            </div>
            <div class="card-body">
                @foreach($otrosVehiculos as $ov)
                    <a href="{{ route('cliente.vehiculo.placa', $ov->identificacion) }}" class="vehiculo-otro">
                        <div style="font-size: 1.8rem; color: var(--brand);">
                            <i class="ri-car-line"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $ov->marca }} {{ $ov->modelo }}</div>
                            <div class="small text-muted">
                                {{ $ov->identificacion }} · {{ $ov->tipo->tipo ?? 'N/A' }}
                                @if($ov->year) · {{ $ov->year }} @endif
                            </div>
                        </div>
                        <i class="ri-arrow-right-s-line fs-4 text-muted"></i>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div class="text-center text-muted small py-3">
        <i class="ri-steering-2-line"></i> Stars Motors · {{ date('Y') }}<br>
        <span style="opacity:.7">Información actualizada automáticamente</span>
    </div>

</main>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="cerrarLightbox()">
    <span class="close-lb">&times;</span>
    <img src="" alt="Foto">
</div>

<script>
    function abrirLightbox(src) {
        const lb = document.getElementById('lightbox');
        lb.querySelector('img').src = src;
        lb.style.display = 'flex';
    }
    function cerrarLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') cerrarLightbox();
    });
</script>
</body>
</html>
