@php
    $registro = $producto ?? null;
@endphp

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
    <input
        type="text"
        id="nombre"
        name="nombre"
        maxlength="150"
        value="{{ old('nombre', $registro?->nombre ?? '') }}"
        class="form-control @error('nombre') is-invalid @enderror"
    >
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
    <textarea
        id="descripcion"
        name="descripcion"
        rows="4"
        maxlength="1000"
        class="form-control @error('descripcion') is-invalid @enderror"
    >{{ old('descripcion', $registro?->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
    <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
        <option value="">Selecciona una categoría</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $registro?->categoria_id) == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    @error('categoria_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input
                type="number"
                id="precio"
                name="precio"
                min="0"
                step="0.01"
                value="{{ old('precio', $registro?->precio) }}"
                class="form-control @error('precio') is-invalid @enderror"
            >
        </div>
        @error('precio')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-4">
        <label for="stock" class="form-label">Cantidad disponible <span class="text-danger">*</span></label>
        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            step="1"
            value="{{ old('stock', $registro?->stock) }}"
            class="form-control @error('stock') is-invalid @enderror"
        >
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
