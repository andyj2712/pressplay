<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        .form-group input {
            min-width: 250px;
            background-color: #e2e8f0;
        }
        h2 {
            color: #1f2937; 
        }
        .bg-main {
            background-color: #d9d9d9; 
            border: 4px solid #7291c5; 
            border-radius: 20px; 
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5); 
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
        .text-error {
            color: #ffffff; 
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="bg-main p-8 rounded-xl w-full max-w-md text-center">
        <h2 class="text-3xl font-bold mb-6">Iniciar Sesión</h2>

        <form method="POST" action="{{ route('administrador.login') }}" class="space-y-6">
            @csrf

            @if ($errors->any())
                <div class="bg-red-600 text-white p-3 rounded-lg text-center font-medium">
                    @foreach ($errors->all() as $error)
                        <p class="text-error">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="form-group">
                <label for="usuario" class="block text-gray-700 text-md font-semibold mb-2">Nombre de Usuario</label>
                <input type="text"
                       name="usuario"
                       id="usuario"
                       value="{{ old('usuario') }}"
                       class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500"
                       placeholder="Ingresa tu usuario"
                       required>
                @error('usuario')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="contraseña" class="block text-gray-700 text-md font-semibold mb-2">Contraseña</label>
                <input type="password"
                       name="contraseña"
                       id="contraseña"
                       class="w-full p-3 border border-gray-600 rounded-lg placeholder-gray-500"
                       placeholder="Ingresa tu contraseña"
                       required>
                @error('login_error')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="submit-btn w-full py-3 text-center text-gray-900 font-bold rounded-lg">
                Entrar
            </button>
        </form>
    </div>
</body>
</html>
