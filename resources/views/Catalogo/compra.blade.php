<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprar {{ $videojuego->titulo }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <img src="{{ $videojuego->imagen_url ?? 'https://via.placeholder.com/500x300?text=Sin+Imagen' }}" class="card-img-top" alt="{{ $videojuego->titulo }}">
                <div class="card-body">
                    <h3 class="card-title">{{ $videojuego->titulo }}</h3>
                    <p class="card-text"><strong>Género:</strong> {{ $videojuego->genero }}</p>
                    <p class="card-text"><strong>Desarrollador:</strong> {{ $videojuego->desarrollador }}</p>
                    <p class="card-text"><strong>Precio:</strong> ${{ number_format($videojuego->precio, 2) }}</p>

                    <!-- Formulario que envía a ruta procesarCompra -->
                    <form method="POST" action="{{ route('carrito.agregar') }}">
s
                        @csrf
                        <input type="hidden" name="videojuego_id" value="{{ $videojuego->id }}">

                        <div class="mb-3">
                            <label for="cliente">Nombre del cliente:</label>
                            <input type="text" id="cliente" name="cliente" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="cantidad">Cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" class="form-control" required min="1" value="1">
                        </div>

                        <button type="submit" class="btn btn-success">Agregar Al carrito</button>
                    </form>

                    <a href="{{ route('catalogo.index') }}" class="btn btn-secondary w-100 mt-2">Volver al Catálogo</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
