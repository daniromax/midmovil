<nav class="navbar navbar-expand-lg navbar-midmovil fixed-top">
    <div class="container">

        {{-- Logo --}}
        <a class="logo-midmovil navbar-brand" href="{{ url('/') }}">MidMovil</a>

        {{-- Toggler móvil --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation"
                style="border:1px solid #00c853;padding:6px 10px;border-radius:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#00c853"
                stroke-width="2.5" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        {{-- Menú colapsable --}}
        <div class="collapse navbar-collapse" id="navbarMain">

            {{-- Links izquierda --}}
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                {{-- Dropdown Smartphones --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Smartphones <i class="bi bi-chevron-down ms-1" style="font-size:.75rem;"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?vista=marcas') }}">Por marca</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?anio=2024') }}">Año 2024</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?anio=2025') }}">Año 2025</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?anio=2026') }}">Año 2026</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?precio=0-200') }}">Menos de 200€</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?precio=200-400') }}">Entre 200€ y 400€</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/smartphones?precio=400-600') }}">Entre 400€ y 600€</a>
                        </li>
                    </ul>
                </li>

                {{-- Comparador --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/comparador') }}">Comparador</a>
                </li>

            </ul>

            {{-- Buscador --}}
            <div class="buscador-navbar mx-lg-3 my-2 my-lg-0">
                <input
                    type="text"
                    id="buscador-input"
                    class="buscador-input"
                    placeholder="Buscar smartphone..."
                    autocomplete="off"
                    spellcheck="false"
                >
                <span class="buscador-icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <div id="buscador-resultados" class="buscador-resultados" style="display:none;"></div>
            </div>

            {{-- Links derecha --}}
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-2">

                @auth
                    {{-- Mi Lista --}}
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-1" href="{{ url('/mi-lista') }}">
                            Mi Lista
                            <span id="badge-favoritos" class="badge rounded-pill"
                                  style="background:var(--color-accent);color:#000;font-size:.75rem;">
                                {{ auth()->user()->smartphones()->count() }}
                            </span>
                        </a>
                    </li>

                    {{-- Dropdown usuario --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ url('/profile') }}">Mi perfil</a>
                            </li>
                            @if(auth()->user()->isAdmin())
                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin') }}">Panel Admin</a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-accent" href="{{ url('/login') }}">Iniciar sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-accent" href="{{ url('/register') }}">Registrarse</a>
                    </li>
                @endauth

            </ul>
        </div>{{-- /.navbar-collapse --}}
    </div>{{-- /.container --}}
</nav>

{{-- Espaciado para navbar fixed-top --}}
<div style="height: 64px;"></div>

<script>
(function () {
    const input      = document.getElementById('buscador-input');
    const caja       = document.getElementById('buscador-resultados');
    if (!input || !caja) return;

    let timer, indice = -1;

    // ── Escucha escritura ───────────────────────────────────────────────────
    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) { cerrar(); return; }
        timer = setTimeout(() => buscar(q), 300);
    });

    // ── Navegación con teclado ──────────────────────────────────────────────
    input.addEventListener('keydown', function (e) {
        const items = caja.querySelectorAll('.buscador-item');
        if (!items.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            indice = Math.min(indice + 1, items.length - 1);
            marcar(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            indice = Math.max(indice - 1, -1);
            marcar(items);
        } else if (e.key === 'Enter' && indice >= 0) {
            e.preventDefault();
            items[indice].click();
        } else if (e.key === 'Escape') {
            cerrar(); input.blur();
        }
    });

    // ── Cerrar al hacer clic fuera ──────────────────────────────────────────
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.buscador-navbar')) cerrar();
    });

    // ── Petición al servidor ────────────────────────────────────────────────
    function buscar(q) {
        fetch('/buscar?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(data => render(q, data))
            .catch(() => {});
    }

    // ── Renderizar resultados ───────────────────────────────────────────────
    function render(q, data) {
        indice = -1;
        if (data.length === 0) {
            caja.innerHTML = '<div class="buscador-vacio">Sin resultados para <strong>' + escHtml(q) + '</strong></div>';
            caja.style.display = 'block';
            return;
        }

        let html = data.map(s => {
            const img = s.imagen
                ? `<img src="${escHtml(s.imagen)}" alt="${escHtml(s.modelo)}" class="buscador-thumb">`
                : `<div class="buscador-thumb d-flex align-items-center justify-content-center" style="font-size:1.4rem;">📱</div>`;

            return `<a href="${escHtml(s.url)}" class="buscador-item">
                        ${img}
                        <div class="buscador-info">
                            <div class="buscador-marca">${escHtml(s.marca)}</div>
                            <div class="buscador-nombre">${escHtml(s.modelo)}</div>
                        </div>
                        <span class="buscador-precio">${escHtml(s.precio)}</span>
                    </a>`;
        }).join('');

        if (data.length >= 6) {
            html += `<a href="/smartphones" class="buscador-ver-todos">Ver todo el catálogo →</a>`;
        }

        caja.innerHTML = html;
        caja.style.display = 'block';
    }

    // ── Utilidades ──────────────────────────────────────────────────────────
    function marcar(items) {
        items.forEach((el, i) => el.classList.toggle('kbd-activo', i === indice));
        if (indice >= 0) items[indice].scrollIntoView({ block: 'nearest' });
    }

    function cerrar() { caja.style.display = 'none'; indice = -1; }

    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
})();
</script>
