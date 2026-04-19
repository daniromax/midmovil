@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')

<h1 class="section-title mb-4">Dashboard</h1>

{{-- Estadísticas --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="p-4 text-center"
             style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
            <div style="font-size:2.8rem;font-weight:700;color:#00c853;">
                {{ $totalSmartphones }}
            </div>
            <div style="color:#9e9e9e;margin-top:.25rem;">Smartphones</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 text-center"
             style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
            <div style="font-size:2.8rem;font-weight:700;color:#00c853;">
                {{ $totalMarcas }}
            </div>
            <div style="color:#9e9e9e;margin-top:.25rem;">Marcas</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 text-center"
             style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;">
            <div style="font-size:2.8rem;font-weight:700;color:#00c853;">
                {{ $totalUsuarios }}
            </div>
            <div style="color:#9e9e9e;margin-top:.25rem;">Usuarios</div>
        </div>
    </div>
</div>

{{-- Últimos smartphones --}}
<div style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;overflow:hidden;">
    <div class="d-flex align-items-center justify-content-between p-3"
         style="border-bottom:1px solid #2e2e2e;">
        <h2 style="color:#f0f0f0;font-size:1rem;font-weight:600;margin:0;">
            Últimos smartphones añadidos
        </h2>
        <a href="{{ route('admin.smartphones.create') }}" class="btn btn-accent btn-sm">
            + Nuevo
        </a>
    </div>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#111;">
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;
                           font-weight:600;text-align:left;border-bottom:1px solid #2e2e2e;">
                    Modelo
                </th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;
                           font-weight:600;text-align:left;border-bottom:1px solid #2e2e2e;">
                    Marca
                </th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;
                           font-weight:600;text-align:left;border-bottom:1px solid #2e2e2e;">
                    Precio
                </th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;
                           font-weight:600;text-align:left;border-bottom:1px solid #2e2e2e;">
                    Estado
                </th>
                <th style="padding:10px 16px;color:#9e9e9e;font-size:.8rem;
                           font-weight:600;text-align:left;border-bottom:1px solid #2e2e2e;">
                    Acciones
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($ultimosSmartphones as $s)
            <tr style="border-bottom:1px solid #2e2e2e;">
                <td style="padding:10px 16px;color:#f0f0f0;font-size:.9rem;">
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
                        <a href="{{ route('smartphones.show', $s) }}"
                           style="font-size:.8rem;color:#9e9e9e;text-decoration:none;
                                  border:1px solid #2e2e2e;border-radius:4px;padding:3px 8px;">
                            Ver
                        </a>
                        <a href="{{ route('admin.smartphones.edit', $s) }}"
                           style="font-size:.8rem;color:#00c853;text-decoration:none;
                                  border:1px solid #00c853;border-radius:4px;padding:3px 8px;">
                            Editar
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
