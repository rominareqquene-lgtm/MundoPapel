@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Editar producto</h1>
            <p>Los campos con * son obligatorios. El precio y la cantidad no pueden ser negativos.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('productos.index') }}">Volver</a>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('productos.update', $producto) }}" novalidate>
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">No se pudo guardar. Revisa los campos marcados.</div>
            @endif

            @include('productos._form')

            <button type="submit" class="btn btn-primary">Actualizar producto</button>
        </form>
    </section>
@endsection
