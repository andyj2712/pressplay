@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Editar Videojuego</h2>

    @if(session('mensaje'))
        <div class="alert alert-success">
            {{ session('mensaje') }}
        </div>
    @endif

    <form action="{{ url('videojuego/' . $videojuego->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre_cliente" class="form-label">Nombre del Cliente</label>
            <input type="text" name="nombre_cliente" class="form-control" value="{{ old('nombre_cliente', $videojuego->nombre_cliente ?? '') }}" readonly>
        </div>

        <div class="mb-3">
            <label for="titulo" class="form-label">Título del Videojuego</label>
            <input type="text" name="titulo" class="form-control" value="{{ $videojuego->titulo }}" readonly>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" name="precio" class="form-control" step="0.01" value="{{ $videojuego->precio }}" required>
        </div>

        <div class="mb-3">
            <label for="genero" class="form-label">Género</label>
            <input type="text" name="genero" class="form-control" value="{{ $videojuego->genero }}" required>
        </div>

        <div class="mb-3">
            <label for="desarrollador" class="form-label">Desarrollador</label>
            <input type="text" name="desarrollador" class="form-control" value="{{ $videojuego->desarrollador }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3" required>{{ $videojuego->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label for="clasificacion" class="form-label">Clasificación</label>
            <input type="text" name="clasificacion" class="form-control" value="{{ $videojuego->clasificacion }}" required>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen del Videojuego</label>
            <input type="file" name="imagen" class="form-control">
            @if($videojuego->imagen)
                <p class="mt-2">Imagen actual:</p>
                <img src="{{ asset('storage/' . $videojuego->imagen) }}" alt="Imagen actual" width="150">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ url('videojuego') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
