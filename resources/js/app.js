import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const btnFavorito = document.getElementById('btn-favorito');
    if (!btnFavorito) return;

    btnFavorito.addEventListener('click', function () {
        const slug       = this.dataset.slug;
        const esFavorito = this.dataset.favorito === 'true';
        const method     = esFavorito ? 'DELETE' : 'POST';
        const url        = '/favoritos/' + slug;

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type':     'application/json',
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const nuevoEstado = data.action === 'added';
                btnFavorito.dataset.favorito = nuevoEstado ? 'true' : 'false';

                btnFavorito.style.borderColor = nuevoEstado ? '#00c853' : '#4a4a4a';
                btnFavorito.style.color       = nuevoEstado ? '#00c853' : '#9e9e9e';

                const icono = btnFavorito.querySelector('svg');
                if (icono) icono.setAttribute('fill', nuevoEstado ? '#00c853' : 'none');

                const texto = btnFavorito.querySelector('#texto-favorito');
                if (texto) texto.textContent = nuevoEstado ? 'En tu lista' : 'Guardar en Mi Lista';

                // badge del contador en la navbar
                const badge = document.getElementById('badge-favoritos');
                if (badge) badge.textContent = data.count;
            }
        })
        .catch(err => console.error('Error:', err));
    });
});
