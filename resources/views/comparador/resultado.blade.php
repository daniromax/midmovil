@extends('layouts.app')

@section('title', 'Comparando smartphones')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">

    {{-- Cabecera --}}
    <div class="mb-4">
        <a href="{{ route('comparador.index') }}"
           style="color:#9e9e9e;text-decoration:none;font-size:.9rem;">
            ← Volver al comparador
        </a>
        <h1 class="section-title mt-3 mb-0">Comparativa</h1>
    </div>

    {{-- Tabla --}}
    <div class="table-responsive">
    <table class="tabla-comparador">

        {{-- THEAD: cabecera con imágenes y datos básicos --}}
        <thead>
            <tr>
                {{-- Celda vacía (columna labels) --}}
                <th style="width:180px;"></th>

                @foreach($smartphones as $s)
                <th>
                    {{-- Imagen --}}
                    <div class="d-flex justify-content-center mb-2"
                         style="height:80px;align-items:center;">
                        @if($s->imagen)
                            <img src="{{ asset('storage/' . $s->imagen) }}"
                                 alt="{{ $s->modelo }}"
                                 style="height:80px;max-width:120px;object-fit:contain;">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                                 viewBox="0 0 24 24" fill="#9e9e9e">
                                <path d="M17 1H7C5.9 1 5 1.9 5 3v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zm0 18H7V3h10v16zm-5 2c.55 0 1-.45 1-1s-.45-1-1-1-1 .45-1 1 .45 1 1 1z"/>
                            </svg>
                        @endif
                    </div>

                    {{-- Marca --}}
                    <div style="color:#00c853;font-size:.8rem;font-weight:600;margin-bottom:4px;">
                        {{ $s->marca->nombre ?? '' }}
                    </div>

                    {{-- Modelo --}}
                    <div style="color:#f0f0f0;font-weight:700;font-size:1rem;margin-bottom:6px;">
                        {{ $s->modelo }}
                    </div>

                    {{-- Precio --}}
                    <div style="color:#00c853;font-size:1.1rem;font-weight:700;margin-bottom:8px;">
                        @if($s->precio)
                            {{ number_format($s->precio, 0, ',', '.') }} €
                        @else
                            <span style="color:#9e9e9e;font-size:.9rem;font-weight:400;">—</span>
                        @endif
                    </div>

                    {{-- Ver ficha --}}
                    <a href="{{ route('smartphones.show', $s) }}"
                       style="color:#9e9e9e;font-size:.8rem;text-decoration:none;
                              border:1px solid #2e2e2e;border-radius:6px;
                              padding:4px 10px;display:inline-block;">
                        Ver ficha completa
                    </a>
                </th>
                @endforeach
            </tr>
        </thead>

        <tbody>

            {{-- ── GENERAL ─────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    General
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('precio')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Precio</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->precio ? number_format($s->precio, 0, ',', '.') . ' €' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('fecha_lanzamiento')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Lanzamiento</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->fecha_lanzamiento
                            ? \Carbon\Carbon::parse($s->fecha_lanzamiento)->format('d/m/Y')
                            : '—' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── SOFTWARE ────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Software
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('sistema_operativo')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Sistema operativo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->sistema_operativo ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('capa_personalizacion')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Capa personalización</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->capa_personalizacion ?? '—' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── DISEÑO ───────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Diseño
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('dimensiones')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Dimensiones</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->dimensiones ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('peso')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Peso</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->peso ? $s->peso . ' g' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('certificado_resistencia')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Resistencia</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->certificado_resistencia ?? '—' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── PANTALLA ─────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Pantalla
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('tipo_pantalla')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Tipo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->tipo_pantalla ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('diagonal_pantalla')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Diagonal</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->diagonal_pantalla ? $s->diagonal_pantalla . '"' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('resolucion_pixeles')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Resolución</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->resolucion_pixeles ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('ratio_refresco')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Refresco</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->ratio_refresco ? $s->ratio_refresco . ' Hz' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('brillo')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Brillo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->brillo ? $s->brillo . ' nits' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('hdr_pantalla')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">HDR</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->hdr_pantalla ?? '—' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── CÁMARA ───────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Cámara
                </td>
            </tr>

            @php
                $vals = $smartphones->map(fn($s) => ($s->cam_principal_resolucion ? $s->cam_principal_resolucion . ' MP' : '') . ' ' . ($s->cam_principal_apertura ?? ''));
                $hayDif = $vals->unique()->count() > 1;
            @endphp
            <tr>
                <td class="spec-label">Principal</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        @if($s->cam_principal_resolucion)
                            {{ $s->cam_principal_resolucion }} MP
                            @if($s->cam_principal_apertura) · {{ $s->cam_principal_apertura }} @endif
                        @else
                            —
                        @endif
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('cam_principal_ois')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">OIS</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->cam_principal_ois ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('cam_uga_resolucion')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Ultra gran angular</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->cam_uga_resolucion ? $s->cam_uga_resolucion . ' MP' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('cam_tele_resolucion')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Teleobjetivo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->cam_tele_resolucion ? $s->cam_tele_resolucion . ' MP' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('selfie_resolucion')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Selfie</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->selfie_resolucion ? $s->selfie_resolucion . ' MP' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php
                $vals = $smartphones->map(fn($s) => ($s->video_resolucion ?? '') . ' ' . ($s->video_fps ? $s->video_fps . 'fps' : ''));
                $hayDif = $vals->unique()->count() > 1;
            @endphp
            <tr>
                <td class="spec-label">Vídeo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        @if($s->video_resolucion)
                            {{ $s->video_resolucion }}
                            @if($s->video_fps) · {{ $s->video_fps }} fps @endif
                        @else
                            —
                        @endif
                    </td>
                @endforeach
            </tr>

            {{-- ── HARDWARE ─────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Hardware
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('procesador')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Procesador</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->procesador ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('gpu')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">GPU</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->gpu ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('ram')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">RAM</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->ram ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('almacenamiento')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Almacenamiento</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->almacenamiento ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('ampliable_sd')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Ampliable con SD</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->ampliable_sd ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── BATERÍA ──────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Batería
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('bateria_capacidad')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Capacidad</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->bateria_capacidad ? number_format($s->bateria_capacidad) . ' mAh' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('carga_rapida_vatios')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Carga rápida</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->carga_rapida_vatios ? $s->carga_rapida_vatios . ' W' : '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('carga_inalambrica')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Carga inalámbrica</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->carga_inalambrica ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('carga_reversible')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Carga reversible</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->carga_reversible ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── CONECTIVIDAD ─────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Conectividad
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('nfc')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">NFC</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->nfc ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('redes_5g')->map(fn($v) => $v ? 'Sí' : 'No')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">5G</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->redes_5g ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('wifi')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Wi-Fi</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->wifi ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('bluetooth')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Bluetooth</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->bluetooth ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('usb_tipo_c')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">USB Tipo-C</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->usb_tipo_c ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('dual_sim')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Dual SIM</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->dual_sim ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── SENSORES ─────────────────────────────────────────────── --}}
            <tr>
                <td class="seccion-header" colspan="{{ $smartphones->count() + 1 }}">
                    Sensores
                </td>
            </tr>

            @php $hayDif = $smartphones->pluck('sensor_huella')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Huella dactilar</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->sensor_huella ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('sensor_huella_tipo')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Tipo de huella</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->sensor_huella_tipo ?? '—' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('giroscopio')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Giróscopo</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->giroscopio ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            @php $hayDif = $smartphones->pluck('barometro')->unique()->count() > 1; @endphp
            <tr>
                <td class="spec-label">Barómetro</td>
                @foreach($smartphones as $s)
                    <td class="spec-value {{ $hayDif ? 'table-diff' : '' }}">
                        {{ $s->barometro ? 'Sí' : 'No' }}
                    </td>
                @endforeach
            </tr>

            {{-- ── FILA FINAL: botones Ver ficha ───────────────────────── --}}
            <tr style="background:#111111;">
                <td></td>
                @foreach($smartphones as $s)
                    <td class="text-center" style="padding:16px;">
                        <a href="{{ route('smartphones.show', $s) }}"
                           class="btn btn-accent w-100">
                            Ver ficha
                        </a>
                    </td>
                @endforeach
            </tr>

        </tbody>
    </table>
    </div>

</div>
@endsection
