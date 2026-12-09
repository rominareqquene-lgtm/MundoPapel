@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Productos</h1>
            <p>Cuadernos, lápices, esferos y el resto de útiles de la papelería.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('productos.create') }}">
            <i class="bi bi-plus-lg"></i> Nuevo producto
        </a>
    </div>

    <section class="panel mb-3">
        <form method="GET" action="{{ route('productos.index') }}" class="filtro">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="buscar" class="form-label">Buscar por nombre</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Ejemplo: esfero">
                </div>
                <div class="col-md-4">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select id="categoria" name="categoria" class="form-select">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((string) request('categoria') === (string) $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('productos.index') }}">Limpiar</a>
                </div>
            </div>
        </form>
    </section>

    <p class="resultado-conteo">
        {{ $productos->total() }} {{ $productos->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}
    </p>

    <section class="panel">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th class="d-none d-md-table-cell">Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th class="d-none d-lg-table-cell">Fecha de registro</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td>
                                <div class="fw-semibold nombre-producto">{{ $producto->nombre }}</div>
                                <div class="texto-secundario d-none d-md-block">{{ Str::limit($producto->descripcion, 70) }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td>${{ number_format((float) $producto->precio, 2, ',', '.') }}</td>
                            <td>
                                <span class="me-1">{{ $producto->stock }}</span>
                                @if ($producto->estaAgotado())
                                    <span class="badge text-bg-danger">Agotado</span>
                                @elseif ($producto->tienePocasExistencias())
                                    <span class="badge text-bg-warning">Pocas</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="acciones">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('productos.edit', $producto) }}" aria-label="Editar">
                                        <i class="bi bi-pencil"></i><span class="d-none d-md-inline"> Editar</span>
                                    </a>
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar">
                                            <i class="bi bi-trash"></i><span class="d-none d-md-inline"> Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                @if ($buscar !== '' || request()->filled('categoria'))
                                    No hay productos que coincidan con la búsqueda.
                                @else
                                    Aún no hay productos registrados.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($productos->hasPages())
            <div class="panel-footer">
                {{ $productos->links() }}
            </div>
        @endif
    </section>
@endsection
