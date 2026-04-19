<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComparadorController extends Controller
{
    public function index()
    {
        $smartphones = \App\Models\Smartphone::with('marca')
            ->orderBy('modelo')
            ->get();

        return view('comparador.index', compact('smartphones'));
    }

    public function comparar(Request $request)
    {
        $ids = array_filter([
            $request->smartphone1,
            $request->smartphone2,
            $request->smartphone3,
        ]);

        if (count($ids) < 2) {
            return redirect()->route('comparador.index')
                ->with('error', 'Selecciona al menos 2 smartphones para comparar.');
        }

        $smartphones = \App\Models\Smartphone::with('marca')
            ->whereIn('slug', $ids)
            ->get()
            ->keyBy('slug');

        // respetamos el orden que eligió el usuario, no el de la BD
        $ordenados = collect($ids)->map(fn($id) => $smartphones[$id] ?? null)->filter();

        return view('comparador.resultado', ['smartphones' => $ordenados]);
    }
}
