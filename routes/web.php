<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

Auth::routes();

// Laravel genera /home tras login, lo redirigimos a la raíz
Route::get('/home', function () {
    return redirect('/');
});

Route::get('/smartphones', [App\Http\Controllers\SmartphoneController::class, 'index'])
    ->name('smartphones.index');
Route::get('/buscar', [App\Http\Controllers\SmartphoneController::class, 'buscar'])
    ->name('smartphones.buscar');
Route::get('/smartphones/{smartphone}', [App\Http\Controllers\SmartphoneController::class, 'show'])
    ->name('smartphones.show');

Route::get('/comparador', [App\Http\Controllers\ComparadorController::class, 'index'])
    ->name('comparador.index');
Route::get('/comparador/resultado', [App\Http\Controllers\ComparadorController::class, 'comparar'])
    ->name('comparador.resultado');

// solo admins
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])
        ->name('dashboard');
    Route::resource('marcas', App\Http\Controllers\Admin\MarcaController::class)
        ->names('marcas');
    Route::resource('smartphones', App\Http\Controllers\Admin\SmartphoneAdminController::class)
        ->names('smartphones');
});

// requiere login
Route::middleware('auth')->group(function () {
    Route::get('/mi-lista', [App\Http\Controllers\FavoritosController::class, 'index'])
        ->name('favoritos.index');
    Route::post('/favoritos/{smartphone:slug}', [App\Http\Controllers\FavoritosController::class, 'store'])
        ->name('favoritos.store');
    Route::delete('/favoritos/{smartphone:slug}', [App\Http\Controllers\FavoritosController::class, 'destroy'])
        ->name('favoritos.destroy');
});
