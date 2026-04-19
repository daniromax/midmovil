@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
<div class="container py-4">
<div class="row g-4">

    {{-- ── SIDEBAR FILTROS ─────────────────────────────────────────────── --}}
    <div class="col-lg-3">
        <div class="p-3" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;position:sticky;top:80px;">

            <h6 class="mb-3 d-flex align-items-center gap-2" style="color:#f0f0f0;font-weight:700;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#00c853" viewBox="0 0 16 16">
                    <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5v-2z"/>
                </svg>
                Filtros
            </h6>

            <form method="GET" action="{{ url('/smartphones') }}">

                {{-- Marca --}}
                <div class="mb-3">
                    <label class="form-label" style="color:#9e9e9e;font-size:.85rem;">Marca</label>
                    <select name="marca" class="form-select"
                            style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;font-size:.9rem;">
                        <option value="">Todas las marcas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}"
                                {{ request('marca') == $marca->id ? 'selected' : '' }}>
                                {{ $marca->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Año --}}
                <div class="mb-3">
                    <label class="form-label" style="color:#9e9e9e;font-size:.85rem;">Año</label>
                    <select name="anio" class="form-select"
                            style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;font-size:.9rem;">
                        <option value="">Todos los años</option>
                        @foreach(['2024','2025','2026'] as $anio)
                            <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>
                                {{ $anio }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Precio --}}
                <div class="mb-3">
                    <label class="form-label" style="color:#9e9e9e;font-size:.85rem;">Precio</label>
                    <select name="precio" class="form-select"
                            style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;font-size:.9rem;">
                        <option value="">Cualquier precio</option>
                        <option value="0-200"   {{ request('precio') === '0-200'   ? 'selected' : '' }}>Menos de 200€</option>
                        <option value="200-400" {{ request('precio') === '200-400' ? 'selected' : '' }}>200€ – 400€</option>
                        <option value="400-600" {{ request('precio') === '400-600' ? 'selected' : '' }}>400€ – 600€</option>
                    </select>
                </div>

                {{-- RAM --}}
                <div class="mb-4">
                    <label class="form-label" style="color:#9e9e9e;font-size:.85rem;">RAM</label>
                    <select name="ram" class="form-select"
                            style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;font-size:.9rem;">
                        <option value="">Cualquier RAM</option>
                        @foreach(['6 GB','8 GB','12 GB','16 GB'] as $ram)
                            <option value="{{ $ram }}" {{ request('ram') === $ram ? 'selected' : '' }}>
                                {{ $ram }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-accent w-100 mb-2">
                    Aplicar filtros
                </button>

            </form>

            <div class="text-center">
                <a href="{{ url('/smartphones') }}"
                   style="color:#9e9e9e;font-size:.85rem;text-decoration:none;">
                    Limpiar filtros
                </a>
            </div>

        </div>
    </div>

    {{-- ── ÁREA PRINCIPAL ──────────────────────────────────────────────── --}}
    <div class="col-lg-9">

        <h1 class="mb-4" style="color:#f0f0f0;font-size:1.6rem;font-weight:700;">
            Smartphones
            <span style="color:#9e9e9e;font-size:1rem;font-weight:400;">
                ({{ $smartphones->total() }} resultados)
            </span>
        </h1>

        @if($smartphones->isEmpty())
            <div class="text-center py-5" style="color:#9e9e9e;">
                <p class="mb-0">No se encontraron smartphones con esos filtros.</p>
                <a href="{{ url('/smartphones') }}" class="btn btn-outline-accent mt-3">
                    Ver todos
                </a>
            </div>
        @else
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

                            {{-- Specs rápidas --}}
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

                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Paginación --}}
            @if($smartphones->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $smartphones->links() }}
                </div>
            @endif
        @endif

    </div>
</div>
</div>
@endsection

@push('styles')
<style>
    .form-select:focus {
        background: #242424 !important;
        border-color: #00c853 !important;
        color: #f0f0f0 !important;
        box-shadow: 0 0 0 2px rgba(0,200,83,.2);
    }
    .form-select option { background: #242424; color: #f0f0f0; }
</style>
@endpush
