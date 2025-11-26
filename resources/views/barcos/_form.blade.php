@csrf

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', $barco->nombre ?? '') }}">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="capacidad" class="form-label">Capacidad</label>
    <input type="number" class="form-control @error('capacidad') is-invalid @enderror" id="capacidad" name="capacidad" value="{{ old('capacidad', $barco->capacidad ?? '') }}">
    @error('capacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="capitan" class="form-label">Capitán</label>
    <input type="text" class="form-control @error('capitan') is-invalid @enderror" id="capitan" name="capitan" value="{{ old('capitan', $barco->capitan ?? '') }}">
    @error('capitan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="categoria" class="form-label">Categoría</label>
    <input type="text" class="form-control @error('categoria') is-invalid @enderror" 
           id="categoria" name="categoria" 
           value="{{ old('categoria', $barco->categoria ?? '') }}">
    @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>


<button class="btn btn-primary" type="submit">Guardar</button>
<a href="{{ route('barcos.index') }}" class="btn btn-secondary">Volver</a>
