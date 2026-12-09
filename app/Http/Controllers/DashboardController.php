<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra las tarjetas del panel con datos reales de MySQL.
     */
    public function index(): View
    {
        $totalProductos = Producto::count();
        $productosDisponibles = Producto::where('stock', '>', 0)->count();
        $productosConPocasExistencias = Producto::where('stock', '<=', Producto::STOCK_BAJO)->count();
        $totalCategorias = Categoria::count();
        $stockBajo = Producto::STOCK_BAJO;

        $productosBajos = Producto::with('categoria')
            ->where('stock', '<=', Producto::STOCK_BAJO)
            ->orderBy('stock')
            ->orderBy('nombre')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProductos',
            'productosDisponibles',
            'productosConPocasExistencias',
            'totalCategorias',
            'stockBajo',
            'productosBajos',
        ));
    }
}
