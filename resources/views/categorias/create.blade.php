@extends('layouts.app')

@section('titulo', 'Nueva categoría')

@section('contenido')
    <div class="page-header">
        <div>
            <h1>Nueva categoría</h1>
            <p>Los campos con * son obligatorios.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('categorias.index') }}">Volver</a>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('categorias.store') }}" novalidate>
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">No se pudo guardar. Revisa los campos marcados.</div>
            @endif

            @include('categorias._form')

            <button type="submit" class="btn btn-primary">Guardar categoría</button>
        </form>
    </section>
@endsection
