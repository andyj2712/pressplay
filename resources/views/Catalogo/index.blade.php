<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Videojuegos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-image: url('https://media.discordapp.net/attachments/843665522357043240/1383302449171009668/Imagen_de_WhatsApp_2025-06-13_a_las_22.27.00_c73e8912.jpg?ex=684e4c4c&is=684cfacc&hm=5e742940ea3ba2b8b571e423189efab02a1f1fa1bcf965f21a2b7df609f89acf&=&format=webp&width=816&height=459');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
        }
        .retro-box {
            background-color: #d9d9d9;
            border: 4px solid #7291c5;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        .retro-btn {
            background-color: #ffcc00;
            border: 3px solid #ff9900;
            font-family: 'Press Start 2P', cursive;
            transition: background-color 0.3s, transform 0.2s;
            color: #1f2937;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .retro-btn:hover {
            background-color: #ff9900;
            transform: scale(1.05);
        }

        .game-card-custom {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border: 2px solid #7291c5;
            height: 440px; 
            justify-content: space-between;
        }
        .game-card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.4);
        }

        .game-card-custom img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.75rem; 
            border: 2px solid #a0c2e3;
        }

        .game-card-custom h5 {
            color: #1f2937;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

       
        .game-description-preview {
            color: #4a5568;
            font-size: 0.8rem;
            text-align: center;
            margin-bottom: 0.75rem; 
            flex-grow: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

       
        .game-price {
            color: #1a6d1f; 
            font-family: 'Press Start 2P', cursive;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .add-to-cart-btn-custom {
            background-color: #28a744;
            border: 3px solid #1e7e34;
            font-family: 'Press Start 2P', cursive;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.75rem;
            transition: background-color 0.3s, transform 0.2s;
            text-transform: uppercase;
            cursor: pointer;
            display: inline-block;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .add-to-cart-btn-custom:hover {
            background-color: #1e7e34;
            transform: scale(1.05);
        }

        
        .main-catalog-title {
            color: #1f2937;
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.4);
            letter-spacing: 2px;
        }

        
        .no-games-alert {
            background-color: rgba(254, 226, 226, 0.9);
            color: #b91c1c;
            padding: 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-align: center;
            border: 2px solid #ef4444;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-start py-10 px-4">

    <div class="flex justify-end mb-6">
        <a href="{{ route('carrito.ver') }}" class="retro-btn text-gray-900 px-4 py-2 rounded-lg text-sm mr-2">
            🛒 Carrito ({{ session('carrito') ? count(session('carrito')) : 0 }})
        </a> 
        <a href="/" class="retro-btn text-gray-900 px-4 py-2 rounded-lg text-sm">
            🏠 Volver al inicio
        </a>
    </div>

    <h2 class="main-catalog-title" style="font-family: 'Press Start 2P', cursive;">Catálogo de Videojuegos</h2>

    @if ($videojuegos->isEmpty())
        <div class="no-games-alert">
            No hay videojuegos disponibles en el catálogo.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 max-w-6xl mx-auto"> 
            @foreach ($videojuegos as $videojuego)
                <div class="game-card-custom">
                    <img src="{{ $videojuego->imagen_url }}"
                            alt="{{ $videojuego->titulo }}"
                            class="">
                    <h5 class="">{{ $videojuego->titulo }}</h5>
                    {{-- Descripción del videojuego --}}
                    <p class="game-description-preview">
                        {{ \Illuminate\Support\Str::limit($videojuego->descripcion, 90) }}
                    </p>
                    {{-- NUEVA SECCIÓN: Precio del videojuego --}}
                    <p class="game-price">
                        Precio: ${{ number_format($videojuego->precio, 2) }}
                    </p>
                    <form action="{{ route('carrito.agregar', $videojuego->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="add-to-cart-btn-custom">➕ Agregar al Carrito</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>