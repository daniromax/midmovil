@extends('admin.layouts.admin')

@section('title', 'Marcas')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="section-title mb-0">Marcas</h1>
    <a href="{{ route('admin.marcas.create') }}" class="btn btn-accent">
        + Nueva marca
    </a>
</div>

<div style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#111;">
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">ID</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Nombre</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Smartphones</th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;font-weight:600;
                           text-align:left;border-bottom:1px solid #2e2e2e;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($marcas as $marca)
            <tr style="border-bottom:1px solid #2e2e2e;">
                <td style="padding:10px 16px;color:#9e9e9e;font-size:.9rem;">{{ $marca->id }}</td>
                <td style="padding:10px 16px;color:#f0f0f0;font-size:.9rem;font-weight:500;">
                    {{ $marca->nombre }}
                </td>
                <td style="padding:10px 16px;color:#9e9e9e;font-size:.9rem;">
                    {{ $marca->smartphones_count }}
                </td>
                <td style="padding:10px 16px;">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.marcas.edit', $marca) }}"
                           style="font-size:.82rem;color:#00c853;text-decoration:none;
                                  border:1px solid #00c853;border-radius:4px;padding:4px 10px;">
                            Editar
                        </a>
                        <form action="{{ route('admin.marcas.destroy', $marca) }}"
                              method="POST" id="del-marca-{{ $marca->id }}">
                            @csrf @method('DELETE')
                            <button type="button"
                                    onclick="if(confirm('¿Eliminar {{ addslashes($marca->nombre) }}?')) document.getElementById('del-marca-{{ $marca->id }}').submit();"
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
                <td colspan="4" style="padding:32px;text-align:center;color:#9e9e9e;">
                    No hay marcas registradas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
