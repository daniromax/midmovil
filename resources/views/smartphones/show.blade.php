@extends('layouts.app')

@section('title', $smartphone->modelo)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav class="mb-4" style="font-size:.88rem;color:#9e9e9e;">
        <a href="{{ url('/') }}" style="color:#9e9e9e;text-decoration:none;">Inicio</a>
        <span class="mx-2">/</span>
        <a href="{{ route('smartphones.index') }}" style="color:#9e9e9e;text-decoration:none;">Smartphones</a>
        <span class="mx-2">/</span>
        <span style="color:#f0f0f0;">{{ $smartphone->modelo }}</span>
    </nav>

    {{-- ── SECCIÓN SUPERIOR ────────────────────────────────────────────── --}}
    <div class="row g-4 mb-5">

        {{-- Columna imagen --}}
        <div class="col-lg-5">
            <div class="d-flex align-items-center justify-content-center mb-3"
                 style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;
                        height:400px;overflow:hidden;">
                @php
                    $imagenesColores = is_array($imagenesColores)
                        ? $imagenesColores
                        : (is_string($imagenesColores)
                            ? json_decode($imagenesColores, true) ?? []
                            : []);
                @endphp
                @if(count($imagenesColores) > 0)
                    <img id="imagen-principal"
                         src="{{ asset('storage/' . reset($imagenesColores)) }}"
                         alt="{{ $smartphone->modelo }}"
                         style="width:100%;height:400px;object-fit:contain;object-position:center;">
                @elseif($smartphone->imagen)
                    <img id="imagen-principal"
                         src="{{ asset('storage/' . $smartphone->imagen) }}"
                         alt="{{ $smartphone->modelo }}"
                         style="width:100%;height:400px;object-fit:contain;object-position:center;">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96"
                         viewBox="0 0 24 24" fill="#9e9e9e">
                        <path d="M17 1H7C5.9 1 5 1.9 5 3v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zm0 18H7V3h10v16zm-5 2c.55 0 1-.45 1-1s-.45-1-1-1-1 .45-1 1 .45 1 1 1z"/>
                    </svg>
                @endif
            </div>

            {{-- Selector de colores --}}
            @if(count($imagenesColores) > 0)
                <div class="d-flex gap-2 flex-wrap justify-content-center">
                    @foreach($imagenesColores as $color => $ruta)
                        <button class="btn-color {{ $loop->first ? 'activo' : '' }}"
                                onclick="cambiarColor('{{ $color }}', '{{ $ruta }}')"
                                style="background:#1a1a1a;
                                       border:2px solid {{ $loop->first ? '#00c853' : '#2e2e2e' }};
                                       color:#f0f0f0;
                                       border-radius:8px;
                                       padding:6px 14px;
                                       font-size:.85rem;
                                       cursor:pointer;
                                       transition:border-color .2s;">
                            {{ $color }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Columna info --}}
        <div class="col-lg-7">

            <div class="mb-1" style="color:#00c853;font-size:.9rem;font-weight:600;">
                {{ $smartphone->marca->nombre ?? '' }}
            </div>

            <h1 class="mb-3" style="color:#f0f0f0;font-size:2rem;font-weight:700;line-height:1.2;">
                {{ $smartphone->modelo }}
            </h1>

            <div class="mb-4" style="color:#00c853;font-size:1.8rem;font-weight:700;">
                @if($smartphone->precio)
                    {{ number_format($smartphone->precio, 0, ',', '.') }} €
                @else
                    <span style="color:#9e9e9e;font-size:1.2rem;font-weight:400;">Precio no disponible</span>
                @endif
            </div>

            <hr style="border-color:#2e2e2e;">

            {{-- Specs rápidas 2x2 --}}
            <div class="row g-2 mb-4">
                <div class="col-6">
                    <div class="p-3" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:8px;">
                        <div style="color:#9e9e9e;font-size:.78rem;margin-bottom:4px;">Procesador</div>
                        <div style="color:#f0f0f0;font-size:.9rem;font-weight:600;">
                            {{ $smartphone->procesador ?? '—' }}
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:8px;">
                        <div style="color:#9e9e9e;font-size:.78rem;margin-bottom:4px;">RAM</div>
                        <div style="color:#f0f0f0;font-size:.9rem;font-weight:600;">
                            {{ $smartphone->ram ?? '—' }}
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:8px;">
                        <div style="color:#9e9e9e;font-size:.78rem;margin-bottom:4px;">Pantalla</div>
                        <div style="color:#f0f0f0;font-size:.9rem;font-weight:600;">
                            @if($smartphone->diagonal_pantalla)
                                {{ $smartphone->diagonal_pantalla }}"
                                @if($smartphone->tipo_pantalla) · {{ $smartphone->tipo_pantalla }} @endif
                            @else
                                —
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:8px;">
                        <div style="color:#9e9e9e;font-size:.78rem;margin-bottom:4px;">Batería</div>
                        <div style="color:#f0f0f0;font-size:.9rem;font-weight:600;">
                            @if($smartphone->bateria_capacidad)
                                {{ number_format($smartphone->bateria_capacidad) }} mAh
                                @if($smartphone->carga_rapida_vatios) · {{ $smartphone->carga_rapida_vatios }}W @endif
                            @else
                                —
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Botones de acción --}}
            <div class="d-flex gap-3 flex-wrap mb-4">
                <a href="{{ route('comparador.index') }}?smartphone1={{ $smartphone->slug }}"
                   class="btn btn-outline-accent">
                    Añadir al comparador
                </a>
                @auth
                    @php
                        $esFavorito = auth()->user()->smartphones()
                            ->where('smartphone_id', $smartphone->id)->exists();
                    @endphp
                    <button
                        id="btn-favorito"
                        data-slug="{{ $smartphone->slug }}"
                        data-favorito="{{ $esFavorito ? 'true' : 'false' }}"
                        style="
                            background: transparent;
                            border: 1px solid {{ $esFavorito ? '#00c853' : '#4a4a4a' }};
                            color: {{ $esFavorito ? '#00c853' : '#9e9e9e' }};
                            border-radius: 8px;
                            padding: 10px 20px;
                            font-size: 0.95rem;
                            font-weight: 500;
                            cursor: pointer;
                            transition: all 0.2s ease;
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                        "
                        onmouseover="if(this.dataset.favorito!=='true'){this.style.borderColor='#00c853';this.style.color='#00c853';}"
                        onmouseout="if(this.dataset.favorito!=='true'){this.style.borderColor='#4a4a4a';this.style.color='#9e9e9e';}">
                        <svg id="icono-favorito" xmlns="http://www.w3.org/2000/svg"
                             width="18" height="18" viewBox="0 0 24 24"
                             fill="{{ $esFavorito ? '#00c853' : 'none' }}"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                        <span id="texto-favorito">
                            {{ $esFavorito ? 'En tu lista' : 'Guardar en Mi Lista' }}
                        </span>
                    </button>
                @endauth
            </div>

            {{-- Datos adicionales --}}
            <div style="color:#9e9e9e;font-size:.85rem;line-height:2;">
                @if($smartphone->fecha_lanzamiento)
                    <div>
                        <span style="color:#555;">Lanzamiento:</span>
                        {{ \Carbon\Carbon::parse($smartphone->fecha_lanzamiento)->format('d/m/Y') }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ── ESPECIFICACIONES COMPLETAS ───────────────────────────────────── --}}
    <h2 class="section-title mb-4">Especificaciones técnicas</h2>

    <div class="accordion" id="accordionSpecs">

        {{-- 1. Software --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-software"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Software
                </button>
            </h2>
            <div id="sec-software" class="accordion-collapse collapse show">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Sistema operativo</td>
                            <td class="spec-value">{{ $smartphone->sistema_operativo ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Capa de personalización</td>
                            <td class="spec-value">{{ $smartphone->capa_personalizacion ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 2. Diseño --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-diseno"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Diseño y construcción
                </button>
            </h2>
            <div id="sec-diseno" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Dimensiones</td>
                            <td class="spec-value">{{ $smartphone->dimensiones ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Peso</td>
                            <td class="spec-value">{{ $smartphone->peso ? $smartphone->peso . ' g' : '—' }}</td></tr>
                        <tr><td class="spec-label">Colores</td>
                            <td class="spec-value">{{ $smartphone->colores ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Materiales</td>
                            <td class="spec-value">{{ $smartphone->materiales ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Tipo de diseño</td>
                            <td class="spec-value">{{ $smartphone->tipo_diseno ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Certificado de resistencia</td>
                            <td class="spec-value">{{ $smartphone->certificado_resistencia ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ratio de pantalla</td>
                            <td class="spec-value">{{ $smartphone->ratio_ocupacion_pantalla ? $smartphone->ratio_ocupacion_pantalla . '%' : '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 3. Pantalla --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-pantalla"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Pantalla
                </button>
            </h2>
            <div id="sec-pantalla" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Tipo</td>
                            <td class="spec-value">{{ $smartphone->tipo_pantalla ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Diagonal</td>
                            <td class="spec-value">{{ $smartphone->diagonal_pantalla ? $smartphone->diagonal_pantalla . '"' : '—' }}</td></tr>
                        <tr><td class="spec-label">Resolución</td>
                            <td class="spec-value">{{ $smartphone->resolucion_pixeles ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Categoría resolución</td>
                            <td class="spec-value">{{ $smartphone->resolucion_categoria ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ratio de aspecto</td>
                            <td class="spec-value">{{ $smartphone->ratio_aspecto ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Protección</td>
                            <td class="spec-value">{{ $smartphone->proteccion_pantalla ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Densidad de píxeles</td>
                            <td class="spec-value">{{ $smartphone->densidad_pixeles ? $smartphone->densidad_pixeles . ' ppi' : '—' }}</td></tr>
                        <tr><td class="spec-label">Ratio de refresco</td>
                            <td class="spec-value">{{ $smartphone->ratio_refresco ? $smartphone->ratio_refresco . ' Hz' : '—' }}</td></tr>
                        <tr><td class="spec-label">Brillo máximo</td>
                            <td class="spec-value">{{ $smartphone->brillo ? $smartphone->brillo . ' nits' : '—' }}</td></tr>
                        <tr><td class="spec-label">HDR</td>
                            <td class="spec-value">{{ $smartphone->hdr_pantalla ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Pantalla plegable</td>
                            <td class="spec-value">{{ $smartphone->pantalla_plegable ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 4. Audio --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-audio"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Audio
                </button>
            </h2>
            <div id="sec-audio" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Conector Jack 3.5mm</td>
                            <td class="spec-value">{{ $smartphone->jack_audio ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Altavoces estéreo</td>
                            <td class="spec-value">{{ $smartphone->altavoces_estereo ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 5. Cámara trasera --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-camara"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Cámara trasera
                </button>
            </h2>
            <div id="sec-camara" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Número de cámaras</td>
                            <td class="spec-value">{{ $smartphone->num_camaras_traseras ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Resolución</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_resolucion ? $smartphone->cam_principal_resolucion . ' MP' : '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Apertura</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_apertura ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Sensor</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_sensor ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Focal</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_focal ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Tamaño píxel</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_pixel ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — Tamaño sensor</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_sensor_size ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Principal — OIS</td>
                            <td class="spec-value">{{ $smartphone->cam_principal_ois ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Ultra gran angular — Resolución</td>
                            <td class="spec-value">{{ $smartphone->cam_uga_resolucion ? $smartphone->cam_uga_resolucion . ' MP' : '—' }}</td></tr>
                        <tr><td class="spec-label">Ultra gran angular — Apertura</td>
                            <td class="spec-value">{{ $smartphone->cam_uga_apertura ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ultra gran angular — Focal</td>
                            <td class="spec-value">{{ $smartphone->cam_uga_focal ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ultra gran angular — Tamaño píxel</td>
                            <td class="spec-value">{{ $smartphone->cam_uga_pixel ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Teleobjetivo — Resolución</td>
                            <td class="spec-value">{{ $smartphone->cam_tele_resolucion ? $smartphone->cam_tele_resolucion . ' MP' : '—' }}</td></tr>
                        <tr><td class="spec-label">Teleobjetivo — Apertura</td>
                            <td class="spec-value">{{ $smartphone->cam_tele_apertura ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Teleobjetivo — Focal</td>
                            <td class="spec-value">{{ $smartphone->cam_tele_focal ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Teleobjetivo — Tamaño píxel</td>
                            <td class="spec-value">{{ $smartphone->cam_tele_pixel ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Vídeo — Resolución</td>
                            <td class="spec-value">{{ $smartphone->video_resolucion ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Vídeo — FPS</td>
                            <td class="spec-value">{{ $smartphone->video_fps ? $smartphone->video_fps . ' fps' : '—' }}</td></tr>
                        <tr><td class="spec-label">Cámara lenta — Resolución</td>
                            <td class="spec-value">{{ $smartphone->video_slow_resolucion ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Cámara lenta — FPS</td>
                            <td class="spec-value">{{ $smartphone->video_slow_fps ? $smartphone->video_slow_fps . ' fps' : '—' }}</td></tr>
                        <tr><td class="spec-label">Flash</td>
                            <td class="spec-value">{{ $smartphone->flash ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Características</td>
                            <td class="spec-value">{{ $smartphone->caracteristicas_camara ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 6. Cámara selfie --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-selfie"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Cámara selfie
                </button>
            </h2>
            <div id="sec-selfie" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Resolución</td>
                            <td class="spec-value">{{ $smartphone->selfie_resolucion ? $smartphone->selfie_resolucion . ' MP' : '—' }}</td></tr>
                        <tr><td class="spec-label">Apertura</td>
                            <td class="spec-value">{{ $smartphone->selfie_apertura ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ángulo</td>
                            <td class="spec-value">{{ $smartphone->selfie_angulo ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Tamaño píxel</td>
                            <td class="spec-value">{{ $smartphone->selfie_pixel ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Vídeo</td>
                            <td class="spec-value">{{ $smartphone->selfie_video_resolucion ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 7. Hardware --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-hardware"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Hardware
                </button>
            </h2>
            <div id="sec-hardware" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Procesador</td>
                            <td class="spec-value">{{ $smartphone->procesador ?? '—' }}</td></tr>
                        <tr><td class="spec-label">GPU</td>
                            <td class="spec-value">{{ $smartphone->gpu ?? '—' }}</td></tr>
                        <tr><td class="spec-label">RAM</td>
                            <td class="spec-value">{{ $smartphone->ram ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Almacenamiento</td>
                            <td class="spec-value">{{ $smartphone->almacenamiento ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Tipo de almacenamiento</td>
                            <td class="spec-value">{{ $smartphone->tipo_almacenamiento ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Ampliable con SD</td>
                            <td class="spec-value">{{ $smartphone->ampliable_sd ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 8. Batería --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-bateria"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Batería
                </button>
            </h2>
            <div id="sec-bateria" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Capacidad</td>
                            <td class="spec-value">{{ $smartphone->bateria_capacidad ? number_format($smartphone->bateria_capacidad) . ' mAh' : '—' }}</td></tr>
                        <tr><td class="spec-label">Tipo</td>
                            <td class="spec-value">{{ $smartphone->bateria_tipo ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Extraíble</td>
                            <td class="spec-value">{{ $smartphone->bateria_extraible ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Carga rápida</td>
                            <td class="spec-value">{{ $smartphone->carga_rapida_vatios ? $smartphone->carga_rapida_vatios . ' W' : '—' }}</td></tr>
                        <tr><td class="spec-label">Carga inalámbrica</td>
                            <td class="spec-value">{{ $smartphone->carga_inalambrica ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Carga reversible</td>
                            <td class="spec-value">{{ $smartphone->carga_reversible ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 9. Sensores --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-sensores"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Sensores
                </button>
            </h2>
            <div id="sec-sensores" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">Huella dactilar</td>
                            <td class="spec-value">{{ $smartphone->sensor_huella ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Tipo de huella</td>
                            <td class="spec-value">{{ $smartphone->sensor_huella_tipo ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Proximidad</td>
                            <td class="spec-value">{{ $smartphone->sensor_proximidad ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Sensor de luz</td>
                            <td class="spec-value">{{ $smartphone->sensor_luz ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Acelerómetro</td>
                            <td class="spec-value">{{ $smartphone->acelerometro ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Brújula</td>
                            <td class="spec-value">{{ $smartphone->brujula ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Giróscopo</td>
                            <td class="spec-value">{{ $smartphone->giroscopio ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Barómetro</td>
                            <td class="spec-value">{{ $smartphone->barometro ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">NFC</td>
                            <td class="spec-value">{{ $smartphone->nfc ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- 10. Conectividad --}}
        <div class="accordion-item" style="background:#1a1a1a;border:1px solid #2e2e2e;margin-bottom:4px;border-radius:8px!important;">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#sec-conectividad"
                        style="background:#1a1a1a;color:#f0f0f0;font-weight:600;border-radius:8px;">
                    Conectividad
                </button>
            </h2>
            <div id="sec-conectividad" class="accordion-collapse collapse">
                <div class="accordion-body p-0">
                    <table class="spec-table">
                        <tr><td class="spec-label">2G</td>
                            <td class="spec-value">{{ $smartphone->redes_2g ?? '—' }}</td></tr>
                        <tr><td class="spec-label">3G</td>
                            <td class="spec-value">{{ $smartphone->redes_3g ?? '—' }}</td></tr>
                        <tr><td class="spec-label">4G</td>
                            <td class="spec-value">{{ $smartphone->redes_4g ?? '—' }}</td></tr>
                        <tr><td class="spec-label">5G</td>
                            <td class="spec-value">{{ $smartphone->redes_5g ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Wi-Fi</td>
                            <td class="spec-value">{{ $smartphone->wifi ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Bluetooth</td>
                            <td class="spec-value">{{ $smartphone->bluetooth ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Tipo SIM</td>
                            <td class="spec-value">{{ $smartphone->sim_tipo ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Dual SIM</td>
                            <td class="spec-value">{{ $smartphone->dual_sim ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">USB Tipo-C</td>
                            <td class="spec-value">{{ $smartphone->usb_tipo_c ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">USB OTG</td>
                            <td class="spec-value">{{ $smartphone->usb_otg ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">GPS</td>
                            <td class="spec-value">{{ $smartphone->gps ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">A-GPS</td>
                            <td class="spec-value">{{ $smartphone->agps ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Glonass</td>
                            <td class="spec-value">{{ $smartphone->glonass ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Galileo</td>
                            <td class="spec-value">{{ $smartphone->galileo ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Beidou</td>
                            <td class="spec-value">{{ $smartphone->beidou ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Radio FM</td>
                            <td class="spec-value">{{ $smartphone->radio_fm ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">UWB</td>
                            <td class="spec-value">{{ $smartphone->uwb ? 'Sí' : 'No' }}</td></tr>
                        <tr><td class="spec-label">Pago móvil</td>
                            <td class="spec-value">{{ $smartphone->pago_movil ?? '—' }}</td></tr>
                        <tr><td class="spec-label">Desbloqueo facial</td>
                            <td class="spec-value">{{ $smartphone->desbloqueo_facial ? 'Sí' : 'No' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

    </div>{{-- /accordion --}}

</div>
@endsection

@push('styles')
<style>
    .accordion-button::after {
        filter: invert(1);
    }
    .accordion-button:not(.collapsed) {
        color: #00c853 !important;
        background: #1a1a1a !important;
        box-shadow: none;
    }
    .accordion-button:focus {
        box-shadow: none;
    }
    .btn-color {
        transition: border-color .2s, color .2s;
    }
    .btn-color:hover {
        border-color: #00c853 !important;
    }
    .btn-color.activo {
        border-color: #00c853 !important;
        color: #00c853 !important;
    }
</style>
@endpush

@push('scripts')
<script>
function cambiarColor(color, ruta) {
    document.getElementById('imagen-principal').src = '/storage/' + ruta;
    document.querySelectorAll('.btn-color').forEach(function(btn) {
        btn.classList.remove('activo');
        btn.style.borderColor = '#2e2e2e';
        btn.style.color = '#f0f0f0';
    });
    event.currentTarget.classList.add('activo');
    event.currentTarget.style.borderColor = '#00c853';
    event.currentTarget.style.color = '#00c853';
}
</script>
@endpush
