@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Nuevo producto</h1>
            <p>Los campos con * son obligatorios. El precio y la cantidad no pueden ser negativos.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('productos.index') }}">Volver</a>
    </div>

    <section class="panel form-panel">
        @if ($categorias->isEmpty())
            <div class="alert alert-warning">
                Primero debes <a href="{{ route('categorias.create') }}">registrar una categoría</a>.
            </div>
        @endif

        <form method="POST" action="{{ route('productos.store') }}" novalidate>
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">No se pudo guardar. Revisa los campos marcados.</div>
            @endif

            @include('productos._form')

            <button type="submit" class="btn btn-primary" @disabled($categorias->isEmpty())>Guardar producto</button>
        </form>
    </section>
@endsection
