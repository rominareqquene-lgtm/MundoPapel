@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Categorías</h1>
            <p>Grupos para organizar cuadernos, lápices, esferos y el resto de útiles.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('categorias.create') }}">
            <i class="bi bi-plus-lg"></i> Nueva categoría
        </a>
    </div>

    <section class="panel">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th class="d-none d-md-table-cell">Descripción</th>
                        <th>Productos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td class="fw-semibold">{{ $categoria->nombre }}</td>
                            <td class="d-none d-md-table-cell">{{ $categoria->descripcion ?: 'Sin descripción' }}</td>
                            <td>{{ $categoria->productos_count }}</td>
                            <td>
                                <div class="acciones">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('categorias.edit', $categoria) }}" aria-label="Editar">
                                        <i class="bi bi-pencil"></i><span class="d-none d-md-inline"> Editar</span>
                                    </a>
                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría?');">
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
                            <td colspan="4" class="text-center text-muted py-4">Aún no hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
