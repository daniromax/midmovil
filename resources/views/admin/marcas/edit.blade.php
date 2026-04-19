@extends('admin.layouts.admin')

@section('title', 'Editar Marca')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.marcas.index') }}"
       style="color:#9e9e9e;text-decoration:none;font-size:.9rem;">← Volver</a>
    <h1 class="section-title mb-0">Editar Marca</h1>
</div>

<div style="max-width:500px;">
    <div style="background:#1a1a1a;border:1px solid #2e2e2e;border-radius:12px;padding:32px;">

        <form method="POST" action="{{ route('admin.marcas.update', $marca) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label style="display:block;color:#9e9e9e;font-size:.88rem;margin-bottom:6px;">
                    Nombre de la marca <span style="color:#ef5350;">*</span>
                </label>
                <input type="text" name="nombre"
                       value="{{ old('nombre', $marca->nombre) }}" required
                       style="width:100%;background:#242424;border:1px solid #2e2e2e;
                              color:#f0f0f0;border-radius:6px;padding:10px 12px;font-size:.95rem;
                              box-sizing:border-box;">
                @error('nombre')
                    <div style="color:#ef5350;font-size:.82rem;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label style="display:block;color:#9e9e9e;font-size:.88rem;margin-bottom:6px;">
                    URL del logo <span style="color:#555;">(opcional)</span>
                </label>
                <input type="text" name="logo"
                       value="{{ old('logo', $marca->logo) }}"
                       style="width:100%;background:#242424;border:1px solid #2e2e2e;
                              color:#f0f0f0;border-radius:6px;padding:10px 12px;font-size:.95rem;
                              box-sizing:border-box;"
                       placeholder="https://...">
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-accent px-4">Guardar cambios</button>
                <a href="{{ route('admin.marcas.index') }}"
                   style="color:#9e9e9e;text-decoration:none;padding:10px 16px;
                          border:1px solid #2e2e2e;border-radius:6px;font-size:.9rem;">
                    Cancelar
                </a>
            </div>
        </form>

    </div>
</div>

@endsection

@push('styles')
<style>
input:focus { border-color: #00c853 !important; outline: none;
              box-shadow: 0 0 0 2px rgba(0,200,83,.15) !important; }
</style>
@endpush
