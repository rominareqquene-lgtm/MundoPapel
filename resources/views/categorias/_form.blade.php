@php
    $registro = $categoria ?? null;
@endphp

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
    <input
        type="text"
        id="nombre"
        name="nombre"
        maxlength="100"
        value="{{ old('nombre', $registro?->nombre ?? '') }}"
        class="form-control @error('nombre') is-invalid @enderror"
    >
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea
        id="descripcion"
        name="descripcion"
        rows="3"
        maxlength="500"
        class="form-control @error('descripcion') is-invalid @enderror"
    >{{ old('descripcion', $registro?->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
