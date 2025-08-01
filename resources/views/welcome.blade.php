<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fuente retro gamer -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Press Start 2P', cursive;
            background-image: url('https://media.discordapp.net/attachments/843665522357043240/1383301752983519353/Imagen_de_WhatsApp_2025-06-13_a_las_22.27.00_0cdc778c.jpg?ex=684e4ba6&is=684cfa26&hm=5f819725741e1283f857129cc32e8c8ea902b1c86c7ab64b68242e8e031c2f9a&=&format=webp&width=1366&height=768');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            background-color: #000;
            min-height: 100vh;
            margin: 0;
        }

        .btn-retro {
            background-color: #f4ff81;
            color: #000;
            border: 4px solid #c6d600;
            padding: 1rem 2.5rem;
            border-radius: 15px;
            font-size: 1rem;
            letter-spacing: 1px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.6);
        }

        .btn-retro:hover {
            background-color: #eeff41;
            transform: scale(1.05);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.8);
        }
    </style>
</head>
<body class="relative overflow-hidden">

    <!-- Botón fijo de Administrador -->
    <div class="fixed top-6 right-6 z-50">
        <a href="/administrador/login" class="btn-retro text-sm px-4 py-2">Entrar como Administrador</a>
    </div>

    <!-- Botón Start centrado más abajo -->
    <main class="flex items-end justify-center h-screen pb-28">
        <a href="/catalogo" class="btn-retro text-lg">START</a>
    </main>

</body>
</html>
