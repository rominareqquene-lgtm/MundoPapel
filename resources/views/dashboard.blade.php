@extends('layouts.app')

@section('titulo', 'Panel principal')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Panel principal</h1>
            <p>Resumen de los útiles registrados en la papelería.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('productos.create') }}">
            <i class="bi bi-plus-lg"></i> Nuevo producto
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="stat-card" href="{{ route('productos.index') }}">
                <span class="stat-icon stat-icon-azul"><i class="bi bi-box-seam"></i></span>
                <span class="stat-label">Total de productos</span>
                <strong class="stat-value">{{ $totalProductos }}</strong>
                <span class="stat-help">Todos los registros</span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="stat-card" href="{{ route('productos.index') }}">
                <span class="stat-icon stat-icon-celeste"><i class="bi bi-check2-circle"></i></span>
                <span class="stat-label">Productos disponibles</span>
                <strong class="stat-value">{{ $productosDisponibles }}</strong>
                <span class="stat-help">Con stock mayor a 0</span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="stat-card stat-card-alerta" href="#pocas-existencias">
                <span class="stat-icon stat-icon-amarillo"><i class="bi bi-exclamation-triangle"></i></span>
                <span class="stat-label">Pocas existencias</span>
                <strong class="stat-value">{{ $productosConPocasExistencias }}</strong>
                <span class="stat-help">Con {{ $stockBajo }} unidades o menos</span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="stat-card" href="{{ route('categorias.index') }}">
                <span class="stat-icon stat-icon-azul"><i class="bi bi-tags"></i></span>
                <span class="stat-label">Categorías</span>
                <strong class="stat-value">{{ $totalCategorias }}</strong>
                <span class="stat-help">Grupos de útiles</span>
            </a>
        </div>
    </div>

    <section class="panel" id="pocas-existencias">
        <div class="panel-header">
            <h2>Productos para reponer</h2>
            <p>Los cinco con menos stock. Un producto entra aquí cuando tiene {{ $stockBajo }} unidades o menos.</p>
        </div>

        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productosBajos as $producto)
                        <tr>
                            <td>
                                <a class="link-producto" href="{{ route('productos.edit', $producto) }}">{{ $producto->nombre }}</a>
                            </td>
                            <td>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td>${{ number_format((float) $producto->precio, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $producto->estaAgotado() ? 'text-bg-danger' : 'text-bg-warning' }}">
                                    {{ $producto->stock }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No hay productos con pocas existencias.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($productosConPocasExistencias > $productosBajos->count())
            <div class="panel-footer">
                Mostrando {{ $productosBajos->count() }} de {{ $productosConPocasExistencias }}.
                <a href="{{ route('productos.index') }}">Ver todos los productos</a>
            </div>
        @endif
    </section>
@endsection
