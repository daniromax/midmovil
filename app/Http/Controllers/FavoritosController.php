<?php

namespace App\Http\Controllers;

use App\Models\Smartphone;
use Illuminate\Http\Request;

class FavoritosController extends Controller
{
    public function index()
    {
        $smartphones = auth()->user()->smartphones()
            ->with('marca')
            ->latest('favoritos.created_at')
            ->get();

        return view('favoritos.index', compact('smartphones'));
    }

    public function store(Smartphone $smartphone)
    {
        $user = auth()->user();

        // evitar duplicados en la tabla pivot
        if (!$user->smartphones()->where('smartphone_id', $smartphone->id)->exists()) {
            $user->smartphones()->attach($smartphone->id);
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'action'  => 'added',
                'count'   => $user->smartphones()->count(),
            ]);
        }

        return back()->with('success', 'Añadido a tu lista.');
    }

    public function destroy(Smartphone $smartphone)
    {
        auth()->user()->smartphones()->detach($smartphone->id);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'action'  => 'removed',
                'count'   => auth()->user()->smartphones()->count(),
            ]);
        }

        return back()->with('success', 'Eliminado de tu lista.');
    }
}
