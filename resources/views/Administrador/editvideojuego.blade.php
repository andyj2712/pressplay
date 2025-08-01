<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Videojuego</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-image: url('https://media.discordapp.net/attachments/843665522357043240/1383302449171009668/Imagen_de_WhatsApp_2025-06-13_a_las_22.27.00_c73e8912.jpg?ex=684e4c4c&is=684cfacc&hm=5e742940ea3ba2b8b571e423189efab02a1f1fa1bcf965f21a2b7df609f89acf&=&format=webp&width=816&height=459'); /* Puedes cambiarla por la tuya */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
 
        }
        .bg-main {
            background-color: #d9d9d9; 
            border: 4px solid #7291c5; 
            border-radius: 20px; 
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5); 
        }
        h2 {
            color: #1f2937; 
            text-align: center; 
        }
        .text-error {
            color: #c53030; 
        }
        input {
            min-width: 250px;
            background-color: #e2e8f0; 
        }
        .submit-btn {
            background-color: #ffcc00; 
            border: 3px solid #ff9900; 
            font-family: 'Press Start 2P', cursive; 
            transition: background-color 0.3s, transform 0.2s;
        }
        .submit-btn:hover {
            background-color: #ff9900; 
            transform: scale(1.05); 
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

<div class="bg-main p-8 rounded-xl w-full max-w-md">
    <h2 class="text-3xl font-bold mb-6">Editar Videojuego</h2>

    <form action="{{ route('admin.videojuegos.update', $videojuego->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="titulo" class="block text-gray-700 text-md font-semibold mb-2">Título:</label>
            <input type="text" name="titulo" value="{{ $videojuego->titulo }}" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
        </div>

        <div>
            <label for="precio" class="block text-gray-700 text-md font-semibold mb-2">Precio:</label>
            <input type="number" name="precio" value="{{ $videojuego->precio }}" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
        </div>

        <div>
            <label for="desarrollador" class="block text-gray-700 text-md font-semibold mb-2">Desarrollador</label>
            <select name="desarrollador" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
                <option value="">Seleccione un Desarrollador</option>
                <option value="Nintendo" {{ isset($videojuego) && $videojuego->desarrollador == 'Nintendo' ? 'selected' : '' }}>Nintendo</option>
                <option value="Mojang" {{ isset($videojuego) && $videojuego->desarrollador == 'Mojang' ? 'selected' : '' }}>Mojang</option>
                <option value="Ubisoft" {{ isset($videojuego) && $videojuego->desarrollador == 'Ubisoft' ? 'selected' : '' }}>Ubisoft</option>
                <option value="EA" {{ isset($videojuego) && $videojuego->desarrollador == 'EA' ? 'selected' : '' }}>EA</option>
                <option value="Rockstar Games" {{ isset($videojuego) && $videojuego->desarrollador == 'Rockstar Games' ? 'selected' : '' }}>Rockstar Games</option>
                <option value="Capcom" {{ isset($videojuego) && $videojuego->desarrollador == 'Capcom' ? 'selected' : '' }}>Capcom</option>
                <option value="Activision" {{ isset($videojuego) && $videojuego->desarrollador == 'Activision' ? 'selected' : '' }}>Activision</option>
            </select>
        </div>

        <div>
            <label for="descripcion" class="block text-gray-700 text-md font-semibold mb-2">Descripción</label>
            <input type="text" name="descripcion" value="{{ $videojuego->descripcion }}" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
        </div>

        <div>
            <label for="clasificacion" class="block text-gray-700 text-md font-semibold mb-2">Clasificación:</label>
            <select name="clasificacion" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
                <option value="">Seleccione la Clasificación:</option>
                <option value="+3" {{ isset($videojuego) && $videojuego->clasificacion == '+3' ? 'selected' : '' }}>+3</option>
                <option value="+7" {{ isset($videojuego) && $videojuego->clasificacion == '+7' ? 'selected' : '' }}>+7</option>
                <option value="+12" {{ isset($videojuego) && $videojuego->clasificacion == '+12' ? 'selected' : '' }}>+12</option>
                <option value="+16" {{ isset($videojuego) && $videojuego->clasificacion == '+16' ? 'selected' : '' }}>+16</option>
                <option value="+18" {{ isset($videojuego) && $videojuego->clasificacion == '+18' ? 'selected' : '' }}>+18</option>
            </select>
        </div>

        <div>
            <label for="imagen_url" class="block text-gray-700 text-md font-semibold mb-2">URL de la imagen</label>
            <input type="url" name="imagen_url" required class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500">
        </div>

        <button type="submit" class="submit-btn w-full py-3 text-center text-gray-900 font-bold rounded-lg">
            Enviar
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('admin.videojuegos.index') }}" class="text-blue-500 hover:underline">← Volver al listado</a>
    </div>
</div>

</body>
</html>
