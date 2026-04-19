@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12" style="max-width:420px;">

            <div class="p-4 p-md-5" style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">

                <h4 class="mb-4 fw-700 text-center" style="color:#f0f0f0;font-weight:700;">
                    Crear cuenta
                </h4>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nombre --}}
                    <div class="mb-3">
                        <label for="name" style="color:#9e9e9e;font-size:.9rem;">
                            Nombre
                        </label>
                        <input id="name" type="text" name="name"
                               value="{{ old('name') }}"
                               required autocomplete="name" autofocus
                               class="form-control mt-1 @error('name') is-invalid @enderror"
                               style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" style="color:#9e9e9e;font-size:.9rem;">
                            Correo electrónico
                        </label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email') }}"
                               required autocomplete="email"
                               class="form-control mt-1 @error('email') is-invalid @enderror"
                               style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Contraseña --}}
                    <div class="mb-3">
                        <label for="password" style="color:#9e9e9e;font-size:.9rem;">
                            Contraseña
                        </label>
                        <div style="position:relative;" class="mt-1">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="form-control @error('password') is-invalid @enderror"
                                style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;
                                       padding-right:44px;"
                            >
                            <button type="button"
                                onclick="togglePassword('password', 'ojo-register-1')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;color:#9e9e9e;padding:0;
                                       display:flex;align-items:center;">
                                <svg id="ojo-register-1" xmlns="http://www.w3.org/2000/svg"
                                    width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirmar contraseña --}}
                    <div class="mb-4">
                        <label for="password_confirmation" style="color:#9e9e9e;font-size:.9rem;">
                            Confirmar contraseña
                        </label>
                        <div style="position:relative;" class="mt-1">
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="form-control"
                                style="background:#242424;border:1px solid #2e2e2e;color:#f0f0f0;
                                       padding-right:44px;"
                            >
                            <button type="button"
                                onclick="togglePassword('password_confirmation', 'ojo-register-2')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;color:#9e9e9e;padding:0;
                                       display:flex;align-items:center;">
                                <svg id="ojo-register-2" xmlns="http://www.w3.org/2000/svg"
                                    width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-accent w-100 py-2">
                        Crear cuenta
                    </button>

                </form>

                <hr style="border-color:#2e2e2e;margin:1.5rem 0;">

                <div class="text-center" style="font-size:.9rem;color:#9e9e9e;">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}"
                       style="color:#00c853;text-decoration:none;font-weight:600;">
                        Iniciar sesión
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4
                c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07
                a3 3 0 1 1-4.24-4.24"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
        `;
        icon.style.color = '#00c853';
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        `;
        icon.style.color = '#9e9e9e';
    }
}
</script>
@endpush

@push('styles')
<style>
    .form-control:focus {
        background: #242424 !important;
        border-color: #00c853 !important;
        color: #f0f0f0 !important;
        box-shadow: 0 0 0 2px rgba(0,200,83,.2);
    }
    .form-control::placeholder { color: #555; }
</style>
@endpush
