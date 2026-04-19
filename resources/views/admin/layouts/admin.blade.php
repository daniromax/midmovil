<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | MidMovil Admin</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📱</text></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="margin:0;padding:0;">

{{-- Navbar admin --}}
<nav style="background:#111;border-bottom:1px solid #2e2e2e;padding:12px 24px;
            display:flex;align-items:center;justify-content:space-between;
            position:sticky;top:0;z-index:100;">
    <div style="display:flex;align-items:center;gap:24px;">
        <a href="/" style="color:#00c853;font-weight:700;font-size:1.2rem;text-decoration:none;">
            MidMovil
        </a>
        <span style="color:#4a4a4a;">|</span>
        <span style="color:#9e9e9e;font-size:.9rem;">Panel de administración</span>
    </div>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="/" style="color:#9e9e9e;font-size:.875rem;text-decoration:none;">
            ← Ver web
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    style="background:transparent;border:1px solid #4a4a4a;color:#9e9e9e;
                           border-radius:6px;padding:6px 14px;font-size:.875rem;cursor:pointer;">
                Cerrar sesión
            </button>
        </form>
    </div>
</nav>

<div style="display:flex;min-height:calc(100vh - 57px);">

    {{-- Sidebar --}}
    <aside style="width:220px;background:#111;border-right:1px solid #2e2e2e;
                  padding:24px 0;flex-shrink:0;">
        <nav>
            <a href="{{ route('admin.dashboard') }}"
               style="display:block;padding:10px 24px;text-decoration:none;font-size:.9rem;
                      color:{{ request()->routeIs('admin.dashboard') ? '#00c853' : '#9e9e9e' }};
                      background:{{ request()->routeIs('admin.dashboard') ? 'rgba(0,200,83,0.08)' : 'transparent' }};
                      border-left:3px solid {{ request()->routeIs('admin.dashboard') ? '#00c853' : 'transparent' }};">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.marcas.index') }}"
               style="display:block;padding:10px 24px;text-decoration:none;font-size:.9rem;
                      color:{{ request()->routeIs('admin.marcas.*') ? '#00c853' : '#9e9e9e' }};
                      background:{{ request()->routeIs('admin.marcas.*') ? 'rgba(0,200,83,0.08)' : 'transparent' }};
                      border-left:3px solid {{ request()->routeIs('admin.marcas.*') ? '#00c853' : 'transparent' }};">
                🏷️ Marcas
            </a>
            <a href="{{ route('admin.smartphones.index') }}"
               style="display:block;padding:10px 24px;text-decoration:none;font-size:.9rem;
                      color:{{ request()->routeIs('admin.smartphones.*') ? '#00c853' : '#9e9e9e' }};
                      background:{{ request()->routeIs('admin.smartphones.*') ? 'rgba(0,200,83,0.08)' : 'transparent' }};
                      border-left:3px solid {{ request()->routeIs('admin.smartphones.*') ? '#00c853' : 'transparent' }};">
                📱 Smartphones
            </a>
        </nav>
    </aside>

    {{-- Contenido principal --}}
    <main style="flex:1;padding:32px;overflow-x:auto;background:#0d0d0d;">

        @if(session('success'))
            <div style="background:rgba(0,200,83,.1);border:1px solid #00c853;color:#00c853;
                        border-radius:8px;padding:12px 16px;margin-bottom:24px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:rgba(239,83,80,.1);border:1px solid #ef5350;color:#ef5350;
                        border-radius:8px;padding:12px 16px;margin-bottom:24px;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>
</div>
</body>
</html>
