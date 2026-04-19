@extends('admin.layouts.admin')

@section('title', 'Smartphones')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <h1 class="section-title mb-0">Smartphones</h1>
    <a href="{{ route('admin.smartphones.create') }}" class="btn btn-accent">
        + Nuevo smartphone
    </a>
</div>

{{-- Buscador --}}
<form method="GET" action="{{ route('admin.smartphones.index') }}" class="mb-4">
    <div class="d-flex gap-2" style="max-width:420px;">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar por modelo..."
               style="flex:1;background:#1a1a1a;border:1px solid #2e2e2e;color:#f0f0f0;
                      border-radius:6px;padding:8px 12px;font-size:.9rem;">
        <button type="submit" class="btn btn-accent px-3">Buscar</button>
        @if(request('buscar'))
            <a href="{{ route('admin.smartphones.index') }}"
               style="color:#9e9e9e;text-decoration:none;padding:8px 12px;
                      border:1px solid #2e2e2e;border-radius:6px;font-size:.9rem;">
                ✕
            </a>
        @endif
    </div>
</form>

<div style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#111;">
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;width:60px;">Img</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Modelo</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Marca</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Precio</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Estado</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($smartphones as $s)
            <tr style="border-bottom:1px solid #2e2e2e;">
                <td style="padding:8px 16px;">
                    @if($s->imagen)
                        <img src="{{ asset('storage/' . $s->imagen) }}"
                             alt="{{ $s->modelo }}"
                             style="width:40px;height:40px;object-fit:contain;border-radius:4px;
                                    background:#242424;">
                    @else
                        <div style="width:40px;height:40px;background:#242424;border-radius:4px;
                                    display:flex;align-items:center;justify-content:center;">
                            <span style="color:#555;font-size:.7rem;">—</span>
                        </div>
                    @endif
                </td>
                <td style="padding:10px 16px;color:#f0f0f0;font-size:.9rem;font-weight:500;">
                    {{ $s->modelo }}
                </td>
                <td style="padding:10px 16px;color:#9e9e9e;font-size:.9rem;">
                    {{ $s->marca->nombre ?? '—' }}
                </td>
                <td style="padding:10px 16px;color:#00c853;font-size:.9rem;">
                    {{ $s->precio ? number_format($s->precio, 0, ',', '.') . ' €' : '—' }}
                </td>
                <td style="padding:10px 16px;font-size:.85rem;">
                    @if($s->estado === 'Disponible')
                        <span class="badge-estado-disponible">{{ $s->estado }}</span>
                    @elseif($s->estado === 'Próximamente')
                        <span class="badge-estado-proximamente">{{ $s->estado }}</span>
                    @else
                        <span class="badge-estado-descatalogado">{{ $s->estado }}</span>
                    @endif
                </td>
                <td style="padding:10px 16px;">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.smartphones.edit', $s) }}"
                           style="font-size:.82rem;color:#00c853;text-decoration:none;
                                  border:1px solid #00c853;border-radius:4px;padding:4px 10px;">
                            Editar
                        </a>
                        <form action="{{ route('admin.smartphones.destroy', $s) }}"
                              method="POST" id="del-sp-{{ $s->id }}">
                            @csrf @method('DELETE')
                            <button type="button"
                                    onclick="if(confirm('¿Eliminar {{ addslashes($s->modelo) }}?')) document.getElementById('del-sp-{{ $s->id }}').submit();"
                                    style="font-size:.82rem;color:#ef5350;background:transparent;
                                           border:1px solid #ef5350;border-radius:4px;
                                           padding:4px 10px;cursor:pointer;">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding:32px;text-align:center;color:#9e9e9e;">
                    No se encontraron smartphones.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($smartphones->hasPages())
        <div style="padding:16px;border-top:1px solid #2e2e2e;">
            {{ $smartphones->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
input:focus { border-color: #00c853 !important; outline: none; }
</style>
@endpush
