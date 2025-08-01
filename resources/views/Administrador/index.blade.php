<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Administrador</title>

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    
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
            text-align: left;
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
            background-color: #f8fafc;
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        .gaming-btn {
            padding: 8px 16px;
            text-decoration: none;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            border: 2px solid;
            transition: all 0.3s ease;
            display: inline-block;
            text-transform: uppercase;
            font-family: 'Press Start 2P', cursive;
            font-size: 10px;
        }

        .btn-edit {
            background-color: #ffcc00;
            border-color: #ff9900;
            color: #1f2937;
        }

        .btn-edit:hover {
            background-color: #ff9900;
            transform: scale(1.05);
        }

        .btn-delete {
            background-color: #dc3545;
            border-color: #b02a37;
        }

        .btn-delete:hover {
            background-color: #b02a37;
            transform: scale(1.05);
        }

        .btn-manage {
            background-color: #28a745;
            border-color: #1e7e34;
            padding: 12px 24px;
            font-size: 12px;
        }

        .btn-manage:hover {
            background-color: #1e7e34;
            transform: scale(1.05);
        }

        .btn-report {
            background-color: #17a2b8;
            border-color: #138496;
            padding: 12px 24px;
            font-size: 12px;
        }

        .btn-report:hover {
            background-color: #138496;
            transform: scale(1.05);
        }

        .btn-back {
            background-color: #6c757d;
            border-color: #545b62;
            padding: 12px 24px;
            font-size: 12px;
        }

        .btn-back:hover {
            background-color: #545b62;
            transform: scale(1.05);
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
            font-size: 1.1rem;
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
            text-align: center;
            margin-bottom: 30px;
            gap: 15px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .gaming-btn {
                font-size: 8px;
                padding: 6px 12px;
            }
            
            th, td {
                padding: 8px;
                font-size: 0.9rem;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🎮 Ventas Realizadas 🎮</h1>

    <div class="button-group">
        <a href="{{ route('admin.videojuegos.index') }}" class="gaming-btn btn-manage">
            🎮 Gestionar Juegos
        </a>
        <a href="{{ route('admin.ventas.reporte') }}" class="gaming-btn btn-report">
            📄 Generar Reporte
        </a>
    </div>
    
    <div class="bg-main p-6">
        @if(session('success'))
            <div class="success-message">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>🎯 Juego</th>
                        <th>💰 Precio Unitario</th>
                        <th>📦 Cantidad</th>
                        <th>💵 Total</th>
                        <th>📅 Fecha</th>
                        <th>🕒 Hora</th>
                        <th>🗑️ Acciones</th> </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                        <tr>
                            <td>{{ $venta->videojuego->titulo ?? 'N/A' }}</td>
                            <td>${{ number_format($venta->precio, 2) }}</td>
                            <td>{{ $venta->cantidad }}</td>
                            <td>${{ number_format($venta->precio * $venta->cantidad, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y') }}</td>
                            <td>{{ $venta->hora_venta }}</td>
                            <td>
                                <form action="{{ route('admin.ventas.destroy', $venta->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta venta? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE') <button type="submit" class="gaming-btn btn-delete">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data"> 🎮 No hay ventas registradas aún 🎮
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 25px; text-align: center;">
            <a href="/" class="gaming-btn btn-back">🏠 Volver al inicio</a>
        </div>
    </div>
</div>

</body>
</html>