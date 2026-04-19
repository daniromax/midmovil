@extends('layouts.app')

@section('title', 'Comparador')

@section('content')
<div class="container py-4">

    {{-- Cabecera --}}
    <div class="mb-4">
        <h1 class="section-title mb-2">Comparador de smartphones</h1>
        <p style="color:#9e9e9e;margin-left:16px;">
            Selecciona 2 o 3 smartphones para comparar sus especificaciones técnicas.
        </p>
    </div>

    {{-- Formulario --}}
    <form method="GET" action="{{ route('comparador.resultado') }}">
        <div class="row g-3 mb-4">

            {{-- Smartphone 1 --}}
            <div class="col-lg-4">
                <label class="form-label fw-600 mb-2"
                       style="color:#00c853;font-weight:600;">
                    Smartphone 1
                </label>
                <select name="smartphone1" class="comparador-select">
                    <option value="">— Selecciona un smartphone —</option>
                    @foreach($smartphones as $s)
                        <option value="{{ $s->slug }}"
                            {{ request('smartphone1') === $s->slug ? 'selected' : '' }}>
                            {{ $s->marca->nombre }} {{ $s->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Smartphone 2 --}}
            <div class="col-lg-4">
                <label class="form-label fw-600 mb-2"
                       style="color:#00c853;font-weight:600;">
                    Smartphone 2
                </label>
                <select name="smartphone2" class="comparador-select">
                    <option value="">— Selecciona un smartphone —</option>
                    @foreach($smartphones as $s)
                        <option value="{{ $s->slug }}"
                            {{ request('smartphone2') === $s->slug ? 'selected' : '' }}>
                            {{ $s->marca->nombre }} {{ $s->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Smartphone 3 (opcional) --}}
            <div class="col-lg-4">
                <label class="form-label mb-2"
                       style="color:#9e9e9e;font-weight:600;">
                    Smartphone 3
                    <span style="font-weight:400;font-size:.85rem;">(opcional)</span>
                </label>
                <select name="smartphone3" class="comparador-select">
                    <option value="">— Opcional —</option>
                    @foreach($smartphones as $s)
                        <option value="{{ $s->slug }}"
                            {{ request('smartphone3') === $s->slug ? 'selected' : '' }}>
                            {{ $s->marca->nombre }} {{ $s->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="text-center mb-3">
            <button type="submit" class="btn btn-accent px-5 py-2"
                    style="font-size:1rem;">
                Comparar ahora
            </button>
        </div>

        @if(session('error'))
            <div style="background:#2d1515;border:1px solid #ef5350;color:#ef5350;
                        border-radius:8px;padding:12px 16px;margin-top:16px;">
                {{ session('error') }}
            </div>
        @endif

    </form>

    {{-- Sección informativa --}}
    <div class="row g-4 mt-4">

        <div class="col-md-4">
            <div class="p-4 text-center h-100"
                 style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                         fill="#00c853" viewBox="0 0 16 16">
                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2zm4.5 5.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                    </svg>
                </div>
                <h6 style="color:#f0f0f0;font-weight:700;margin-bottom:.5rem;">
                    Compara specs
                </h6>
                <p style="color:#9e9e9e;font-size:.9rem;margin:0;">
                    Pantalla, batería, cámara y mucho más
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 text-center h-100"
                 style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                         fill="#00c853" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.553.553 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                </div>
                <h6 style="color:#f0f0f0;font-weight:700;margin-bottom:.5rem;">
                    Detecta diferencias
                </h6>
                <p style="color:#9e9e9e;font-size:.9rem;margin:0;">
                    Las diferencias se resaltan visualmente
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 text-center h-100"
                 style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                         fill="#00c853" viewBox="0 0 16 16">
                        <path d="M5 2a2 2 0 0 0-2 2v2H1a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h2v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h2a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-2V4a2 2 0 0 0-2-2H5zm0 1h6a1 1 0 0 1 1 1v2H4V4a1 1 0 0 1 1-1z"/>
                    </svg>
                </div>
                <h6 style="color:#f0f0f0;font-weight:700;margin-bottom:.5rem;">
                    Hasta 3 dispositivos
                </h6>
                <p style="color:#9e9e9e;font-size:.9rem;margin:0;">
                    Compara hasta 3 móviles a la vez
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
