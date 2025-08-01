<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de videojuegos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-image: url('https://media.discordapp.net/attachments/843665522357043240/1383302449171009668/Imagen_de_WhatsApp_2025-06-13_a_las_22.27.00_c73e8912.jpg?ex=684e4c4c&is=684cfacc&hm=5e742940ea3ba2b8b571e423189efab02a1f1fa1bcf965f21a2b7df609f89acf&=&format=webp&width=816&height=459');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #1f2937;
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .bg-main {
            background-color: #d9d9d9;
            border: 4px solid #7291c5;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .table-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #7291c5;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8fafc !important;
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        tbody tr {
            background-color: #f9f9f9;
        }

        .gaming-btn {
            padding: 10px 20px;
            text-decoration: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            border: 2px solid;
            transition: all 0.3s ease;
            display: inline-block;
            text-transform: uppercase;
            font-family: 'Press Start 2P', cursive;
            font-size: 10px;
            margin: 0 5px;
        }

        .btn-catalog {
            background-color: #1e40af;
            border-color: #1e3a8a;
        }

        .btn-catalog:hover {
            background-color: #1e3a8a;
            transform: scale(1.05);
        }

        .btn-add {
            background-color: #16a34a;
            border-color: #15803d;
        }

        .btn-add:hover {
            background-color: #15803d;
            transform: scale(1.05);
        }

        .btn-home {
            background-color: #0ea5e9;
            border-color: #0284c7;
        }

        .btn-home:hover {
            background-color: #0284c7;
            transform: scale(1.05);
        }

        .btn-main {
            background-color: #7c3aed;
            border-color: #6d28d9;
        }

        .btn-main:hover {
            background-color: #6d28d9;
            transform: scale(1.05);
        }

        .btn-edit {
            background-color: #ffcc00;
            border-color: #ff9900;
            color: #1f2937;
            padding: 6px 12px;
            font-size: 8px;
        }

        .btn-edit:hover {
            background-color: #ff9900;
            transform: scale(1.05);
        }

        .btn-delete {
            background-color: #dc3545;
            border-color: #b02a37;
            padding: 6px 12px;
            font-size: 8px;
            border: 2px solid #b02a37;
            cursor: pointer;
        }

        .btn-delete:hover {
            background-color: #b02a37;
            transform: scale(1.05);
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .success-message {
            background-color: rgba(34, 197, 94, 0.9);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            border: 2px solid #16a34a;
        }

        .button-group {
            text-align: right;
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .gaming-btn {
                font-size: 8px;
                padding: 8px 16px;
            }

            .btn-edit, .btn-delete {
                font-size: 7px;
                padding: 4px 8px;
            }

            th, td {
                padding: 8px;
                font-size: 0.9rem;
            }

            h1 {
                font-size: 2rem;
            }

            .button-group {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            table {
                font-size: 0.8rem;
            }

            th, td {
                padding: 6px;
            }

            .gaming-btn {
                font-size: 7px;
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🎮 Gestión de Videojuegos 🎮</h1>

    <div class="bg-main p-6">
        @if (session('mensaje'))
            <div class="success-message">
                ✅ {{ session('mensaje') }}
            </div>
        @endif

        <div class="button-group">
            <a href="{{ route('administrador.index') }}" class="gaming-btn btn-main">
               🚀 Ir al Panel Principal
            </a>

            <a href="{{ url('/catalogo') }}" class="gaming-btn btn-catalog">
                📚 Catálogo
            </a>

            <a href="{{ url('administrador/videojuegos/create') }}" class="gaming-btn btn-add">
                ➕ Videojuego
            </a>

            <a href="/" class="gaming-btn btn-home">
                🏠 Regresar al inicio
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>🆔 ID</th>
                        <th>🎯 Título</th>
                        <th>💰 Precio</th>
                        <th>🎮 Género</th>
                        <th>🏭 Desarrollador</th>
                        <th>🔞 Clasificación</th>
                        <th>⚙️ Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($videojuegos as $videojuego)
                        <tr>
                            <td>{{ $videojuego->id }}</td>
                            <td><strong>{{ $videojuego->titulo }}</strong></td>
                            <td>${{ number_format($videojuego->precio, 2) }}</td>
                            <td>{{ $videojuego->genero }}</td>
                            <td>{{ $videojuego->desarrollador }}</td>
                            <td>
                                <span style="background-color: #7291c5; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">
                                    {{ $videojuego->clasificacion }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.videojuegos.edit', $videojuego->id) }}" class="gaming-btn btn-edit">
                                        ✏️ Editar
                                    </a>
                                    <form action="{{ route('admin.videojuegos.destroy', $videojuego->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('¿Seguro de eliminar?')"
                                                class="gaming-btn btn-delete">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
