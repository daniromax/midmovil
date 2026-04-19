<footer class="footer-midmovil mt-auto">
    <div class="container">
        <div class="row gy-4">

            {{-- Columna izquierda: marca --}}
            <div class="col-12 col-md-4">
                <div class="fw-700 mb-2" style="color:var(--color-accent);font-size:1.3rem;font-weight:700;">
                    MidMovil
                </div>
                <p class="mb-0" style="color:var(--color-text-muted);font-size:.9rem;">
                    Tu guía de smartphones de gama media
                </p>
            </div>

            {{-- Columna central: enlaces --}}
            <div class="col-12 col-md-4">
                <p class="fw-600 mb-2" style="color:var(--color-text);font-weight:600;">
                    Enlaces rápidos
                </p>
                <ul class="list-unstyled mb-0" style="font-size:.9rem;">
                    <li class="mb-1">
                        <a href="{{ url('/') }}"
                           style="color:var(--color-text-muted);text-decoration:none;"
                           onmouseover="this.style.color='var(--color-accent)'"
                           onmouseout="this.style.color='var(--color-text-muted)'">
                            Inicio
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="{{ url('/smartphones') }}"
                           style="color:var(--color-text-muted);text-decoration:none;"
                           onmouseover="this.style.color='var(--color-accent)'"
                           onmouseout="this.style.color='var(--color-text-muted)'">
                            Catálogo
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/comparador') }}"
                           style="color:var(--color-text-muted);text-decoration:none;"
                           onmouseover="this.style.color='var(--color-accent)'"
                           onmouseout="this.style.color='var(--color-text-muted)'">
                            Comparador
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Columna derecha: copyright --}}
            <div class="col-12 col-md-4 d-flex align-items-end">
                <p class="mb-0" style="color:var(--color-text-muted);font-size:.85rem;">
                    &copy; 2026 MidMovil. Todos los derechos reservados.
                </p>
            </div>

        </div>
    </div>
</footer>
