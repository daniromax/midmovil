@extends('admin.layouts.admin')

@section('title', 'Editar: ' . $smartphone->modelo)

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.smartphones.index') }}"
       style="color:#9e9e9e;text-decoration:none;font-size:.9rem;">← Volver</a>
    <h1 class="section-title mb-0">Editar: {{ $smartphone->modelo }}</h1>
</div>

<form method="POST" action="{{ route('admin.smartphones.update', $smartphone) }}"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('admin.smartphones._form')

    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-accent px-5">Guardar cambios</button>
        <a href="{{ route('admin.smartphones.index') }}"
           style="color:#9e9e9e;text-decoration:none;padding:10px 16px;
                  border:1px solid #2e2e2e;border-radius:6px;font-size:.9rem;">
            Cancelar
        </a>
    </div>
</form>

@endsection
