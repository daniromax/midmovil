<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Smartphone;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalSmartphones'   => Smartphone::count(),
            'totalMarcas'        => Marca::count(),
            'totalUsuarios'      => User::count(),
            'ultimosSmartphones' => Smartphone::with('marca')->latest()->take(5)->get(),
        ]);
    }
}
