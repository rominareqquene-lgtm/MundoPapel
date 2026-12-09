<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

/*
| Rutas de Mundo Papel.
| La ruta indica la dirección. El controlador hace el trabajo. La vista muestra el resultado.
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('categorias', CategoriaController::class)
    ->parameters(['categorias' => 'categoria'])
    ->except(['show']);

Route::resource('productos', ProductoController::class)
    ->parameters(['productos' => 'producto'])
    ->except(['show']);
