<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Smartphone;
use Illuminate\Http\Request;

class SmartphoneController extends Controller
{
    public function index(Request $request)
    {
        $query = Smartphone::with('marca');

        // filtros opcionales, solo se aplican si vienen en la request
        if ($request->filled('marca')) {
            $query->where('marca_id', $request->marca);
        }
        if ($request->filled('anio')) {
            $query->whereYear('fecha_lanzamiento', $request->anio);
        }
        if ($request->filled('precio')) {
            [$min, $max] = explode('-', $request->precio);
            $query->whereBetween('precio', [(int)$min, (int)$max]);
        }
        if ($request->filled('ram')) {
            $query->where('ram', 'like', '%' . $request->ram . '%');
        }

        $smartphones = $query->latest()->paginate(12)->withQueryString();
        $marcas      = Marca::orderBy('nombre')->get();

        return view('smartphones.index', compact('smartphones', 'marcas'));
    }

    public function buscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = Smartphone::with('marca')
            ->where(function ($query) use ($q) {
                $query->where('modelo', 'like', "%{$q}%")
                      ->orWhereHas('marca', fn($m) => $m->where('nombre', 'like', "%{$q}%"));
            })
            ->orderBy('fecha_lanzamiento', 'desc')
            ->limit(6) // máximo 6 sugerencias en el desplegable
            ->get()
            ->map(fn($s) => [
                'modelo' => $s->modelo,
                'marca'  => $s->marca->nombre ?? '',
                'precio' => $s->precio
                    ? number_format($s->precio, 0, ',', '.') . ' €'
                    : 'Sin precio',
                'imagen' => $s->imagen ? asset('storage/' . $s->imagen) : null,
                'url'    => route('smartphones.show', $s),
            ]);

        return response()->json($results);
    }

    public function show(Smartphone $smartphone)
    {
        $smartphone->load('marca');
        $imagenesColores = $smartphone->imagenes_colores ?? [];

        return view('smartphones.show', compact('smartphone', 'imagenesColores'));
    }
}
