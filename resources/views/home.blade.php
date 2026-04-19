@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

{{-- ── HERO ──────────────────────────────────────────────────────────────── --}}
<section style="min-height:520px;
                background:linear-gradient(180deg,#0d0d0d 0%,#1a1a1a 100%);
                display:flex; align-items:center;">
    <div class="container text-center py-5">

        <span class="d-inline-block mb-4 px-3 py-1 rounded-pill"
              style="background:rgba(0,200,83,.15);
                     color:#00c853;
                     font-size:.85rem;
                     font-weight:600;
                     border:1px solid rgba(0,200,83,.3);">
            Smartphones de gama media 2025-2026
        </span>

        <h1 class="fw-700 mb-3" style="font-size:clamp(2rem,5vw,3.2rem);font-weight:700;line-height:1.15;">
            <span style="color:#f0f0f0;">Encuentra tu smartphone</span><br>
            <span style="color:#00c853;">perfecto</span>
        </h1>

        <p class="mb-5 mx-auto" style="max-width:560px;color:#9e9e9e;font-size:1.1rem;line-height:1.7;">
            Compara especificaciones técnicas, descubre los mejores precios
            y encuentra el móvil que se adapta a ti.
        </p>

        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ url('/smartphones') }}" class="btn btn-accent px-4 py-2" style="font-size:1rem;">
                Ver catálogo
            </a>
            <a href="{{ url('/comparador') }}" class="btn btn-outline-accent px-4 py-2" style="font-size:1rem;">
                Ir al comparador
            </a>
        </div>

    </div>
</section>

{{-- ── ESTADÍSTICAS ─────────────────────────────────────────────────────── --}}
@if($totalSmartphones > 0)
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center g-4">

            <div class="col-6 col-md-3">
                <div class="text-center p-4 rounded-3"
                     style="background:#1a1a1a;border:1px solid #2e2e2e;">
                    <div style="font-size:2.5rem;font-weight:700;color:#00c853;">
                        {{ $totalSmartphones }}
                    </div>
                    <div style="color:#9e9e9e;font-size:.9rem;margin-top:.25rem;">
                        Smartphones
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="text-center p-4 rounded-3"
                     style="background:#1a1a1a;border:1px solid #2e2e2e;">
                    <div style="font-size:2.5rem;font-weight:700;color:#00c853;">
                        {{ $totalMarcas }}
                    </div>
                    <div style="color:#9e9e9e;font-size:.9rem;margin-top:.25rem;">
                        Marcas
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

{{-- ── ÚLTIMAS INCORPORACIONES ──────────────────────────────────────────── --}}
<section class="py-5">
    <div class="container">

        <h2 class="section-title mb-4">Últimas incorporaciones</h2>

        @if($smartphones->isEmpty())
            <div class="text-center py-5">
                <p style="color:#9e9e9e;font-size:1.05rem;">
                    Próximamente añadiremos los primeros smartphones. ¡Vuelve pronto!
                </p>
                <a href="{{ url('/comparador') }}" class="btn btn-accent mt-2">
                    Ir al comparador
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($smartphones as $smartphone)
                <div class="col-lg-4 col-md-6">
                    <div class="card-smartphone h-100 d-flex flex-column">

                        {{-- Imagen --}}
                        <div class="d-flex align-items-center justify-content-center"
                             style="background:#242424;height:200px;border-radius:12px 12px 0 0;overflow:hidden;">
                            @if($smartphone->imagen)
                                <img src="{{ asset('storage/' . $smartphone->imagen) }}"
                                     alt="{{ $smartphone->modelo }}"
                                     style="width:100%;height:200px;object-fit:contain;object-position:center;">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="64" height="64" viewBox="0 0 24 24"
                                     fill="#9e9e9e">
                                    <path d="M17 1H7C5.9 1 5 1.9 5 3v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zm0 18H7V3h10v16zm-5 2c.55 0 1-.45 1-1s-.45-1-1-1-1 .45-1 1 .45 1 1 1z"/>
                                </svg>
                            @endif
                        </div>

                        {{-- Cuerpo --}}
                        <div class="d-flex flex-column flex-grow-1" style="padding:16px;">

                            <div class="card-spec mb-1">
                                {{ $smartphone->marca->nombre ?? '—' }}
                            </div>

                            <div class="mb-2" style="color:#f0f0f0;font-weight:600;font-size:1.05rem;">
                                {{ $smartphone->modelo }}
                            </div>

                            <div class="card-price mb-3">
                                @if($smartphone->precio)
                                    {{ number_format($smartphone->precio, 0, ',', '.') }} €
                                @else
                                    Consultar precio
                                @endif
                            </div>

                            <div class="card-spec mb-3 d-flex gap-3">
                                @if($smartphone->ram)
                                    <span>{{ $smartphone->ram }}</span>
                                @endif
                                @if($smartphone->bateria_capacidad)
                                    <span>{{ number_format($smartphone->bateria_capacidad) }} mAh</span>
                                @endif
                            </div>

                            <a href="{{ route('smartphones.show', $smartphone) }}"
                               class="btn btn-accent w-100 mt-auto">
                                Ver ficha
                            </a>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

{{-- ── COMPARADOR CTA ───────────────────────────────────────────────────── --}}
<section style="background:#1a1a1a;padding:60px 0;">
    <div class="container text-center">

        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
             viewBox="0 0 24 24" fill="none" stroke="#00c853"
             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
             class="mb-4">
            <rect x="2"  y="4" width="9"  height="16" rx="2"/>
            <rect x="13" y="4" width="9"  height="16" rx="2"/>
        </svg>

        <h2 class="fw-700 mb-3" style="color:#f0f0f0;font-weight:700;">
            ¿No sabes cuál elegir?
        </h2>

        <p class="mb-4 mx-auto" style="max-width:500px;color:#9e9e9e;font-size:1rem;line-height:1.7;">
            Usa nuestro comparador para enfrentar las especificaciones
            de 2 o 3 smartphones a la vez.
        </p>

        <a href="{{ url('/comparador') }}" class="btn btn-accent px-4 py-2">
            Ir al comparador
        </a>

    </div>
</section>

@endsection
