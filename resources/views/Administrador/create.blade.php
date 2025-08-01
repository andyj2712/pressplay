<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nueva Venta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="time"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #007bff;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        ul {
            padding-left: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Registrar Nueva Venta</h2>

    @if ($errors->any())
        <div class="alert-danger">
            <strong>Por favor corrige los errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ventas.store') }}" method="POST">
        @csrf

        <label for="nombre_cliente">Nombre del Cliente</label>
        <input type="text" name="nombre_cliente" id="nombre_cliente" value="{{ old('nombre_cliente') }}" required>

        <label for="titulo_videojuego">Título del Videojuego</label>
        <input type="text" name="titulo_videojuego" id="titulo_videojuego" value="{{ old('titulo_videojuego') }}" required>

        <label for="precio">Precio Unitario</label>
        <input type="number" step="0.01" min="0" name="precio" id="precio" value="{{ old('precio') }}" required>

        <label for="cantidad">Cantidad</label>
        <input type="number" min="1" name="cantidad" id="cantidad" value="{{ old('cantidad') }}" required>

        <label for="fecha_venta">Fecha de Venta</label>
        <input type="date" name="fecha_venta" id="fecha_venta" value="{{ old('fecha_venta') }}" required>

        <label for="hora_venta">Hora de Venta</label>
        <input type="time" name="hora_venta" id="hora_venta" value="{{ old('hora_venta') }}" required>

        <button type="submit" class="btn btn-primary">Guardar Venta</button>
        <a href="{{ route('admin.ventas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

</body>
</html>