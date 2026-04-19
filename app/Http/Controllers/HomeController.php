<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // últimos 6 para la portada
        $smartphones = \App\Models\Smartphone::with('marca')
            ->latest()
            ->take(6)
            ->get();

        $totalSmartphones = \App\Models\Smartphone::count();
        $totalMarcas      = \App\Models\Marca::count();

        return view('home', compact('smartphones', 'totalSmartphones', 'totalMarcas'));
    }
}
