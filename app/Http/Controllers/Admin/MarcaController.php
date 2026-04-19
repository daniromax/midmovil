<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::withCount('smartphones')->orderBy('nombre')->get();
        return view('admin.marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('admin.marcas.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:255|unique:marcas']);
        Marca::create(['nombre' => $request->nombre, 'logo' => $request->logo]);
        return redirect()->route('admin.marcas.index')->with('success', 'Marca creada correctamente.');
    }

    public function edit(Marca $marca)
    {
        return view('admin.marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate(['nombre' => 'required|string|max:255|unique:marcas,nombre,' . $marca->id]);
        $marca->update(['nombre' => $request->nombre, 'logo' => $request->logo]);
        return redirect()->route('admin.marcas.index')->with('success', 'Marca actualizada.');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect()->route('admin.marcas.index')->with('success', 'Marca eliminada.');
    }
}
