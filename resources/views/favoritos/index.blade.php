@extends('layouts.app')

@section('title', 'Mi Lista')

@section('content')
<div class="container py-4">

    {{-- Cabecera --}}
    <div class="mb-4">
        <h1 class="section-title mb-2">Mi Lista</h1>
        <p style="color:#9e9e9e;margin-left:16px;margin-bottom:.25rem;">
            Tus smartphones guardados
        </p>
        <p style="color:#00c853;margin-left:16px;font-weight:600;font-size:.95rem;">
            {{ $smartphones->count() }} dispositivo{{ $smartphones->count() !== 1 ? 's' : '' }} guardado{{ $smartphones->count() !== 1 ? 's' : '' }}
        </p>
    </div>

    @if($smartphones->isEmpty())
        {{-- Lista vacía --}}
        <div class="d-flex justify-content-center">
            <div class="p-5 text-center"
                 style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;max-width:420px;width:100%;">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56"
                     fill="#9e9e9e" viewBox="0 0 16 16" class="mb-4">
                    <path d="M8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
                </svg>
                <h5 style="color:#f0f0f0;font-weight:700;margin-bottom:.75rem;">
                    Tu lista está vacía
                </h5>
                <p style="color:#9e9e9e;font-size:.9rem;margin-bottom:1.5rem;">
                    Explora el catálogo y guarda los smartphones que más te interesen
                </p>
                <a href="{{ route('smartphones.index') }}" class="btn btn-accent px-4">
                    Ver catálogo
                </a>
            </div>
        </div>

    @else
        {{-- Grid de favoritos --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($smartphones as $smartphone)
            <div class="col">
                <div class="card-smartphone h-100 d-flex flex-column">

                    {{-- Imagen --}}
                    <div class="d-flex align-items-center justify-content-center"
                         style="background:#242424;height:220px;border-radius:12px 12px 0 0;overflow:hidden;">
                        @if($smartphone->imagen)
                            <img src="{{ asset('storage/' . $smartphone->imagen) }}"
                                 alt="{{ $smartphone->modelo }}"
                                 style="width:100%;height:220px;object-fit:contain;object-position:center;">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                                 viewBox="0 0 24 24" fill="#9e9e9e">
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

                        <div class="card-price mb-2">
                            @if($smartphone->precio)
                                {{ number_format($smartphone->precio, 0, ',', '.') }} €
                            @else
                                <span style="color:#9e9e9e;font-size:1rem;font-weight:400;">Consultar precio</span>
                            @endif
                        </div>

                        <div class="card-spec mb-3" style="font-size:.82rem;line-height:1.8;">
                            @if($smartphone->ram)
                                <span>{{ $smartphone->ram }}</span>
                            @endif
                            @if($smartphone->ram && $smartphone->bateria_capacidad)
                                <span style="color:#444;"> · </span>
                            @endif
                            @if($smartphone->bateria_capacidad)
                                <span>{{ number_format($smartphone->bateria_capacidad) }} mAh</span>
                            @endif
                            @if($smartphone->diagonal_pantalla)
                                <span style="color:#444;"> · </span>
                                <span>{{ $smartphone->diagonal_pantalla }}"</span>
                            @endif
                        </div>

                        <a href="{{ route('smartphones.show', $smartphone) }}"
                           class="btn btn-accent w-100 mt-auto">
                            Ver ficha
                        </a>

                        {{-- Quitar de Mi Lista --}}
                        <form action="{{ route('favoritos.destroy', $smartphone) }}"
                              method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="
                                background: transparent;
                                border: 1px solid #4a4a4a;
                                color: #9e9e9e;
                                border-radius: 8px;
                                padding: 8px 16px;
                                font-size: 0.85rem;
                                width: 100%;
                                cursor: pointer;
                                transition: all 0.2s ease;
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                gap: 6px;
                            "
                            onmouseover="this.style.borderColor='#ef5350';this.style.color='#ef5350';"
                            onmouseout="this.style.borderColor='#4a4a4a';this.style.color='#9e9e9e';">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                                Quitar de Mi Lista
                            </button>
                        </form>

                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
