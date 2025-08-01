<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Carrito de compra</title>

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            cursor: url('https://cur.cursors-4u.net/cursors/cur-13/cur1144.cur'), auto;
            background-image: url('https://media.discordapp.net/attachments/843665522357043240/1383302449171009668/Imagen_de_WhatsApp_2025-06-13_a_las_22.27.00_c73e8912.jpg?ex=684e4c4c&is=684cfacc&hm=5e742940ea3ba2b8b571e423189efab02a1f1fa1bcf965f21a2b7df609f89acf&=&format=webp&width=816&height=459');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            margin: 0;
            padding: 20px;
        }

        a, button {
            cursor: url('https://cur.cursors-4u.net/games/gam-13/gam1246.cur'), pointer;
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
            padding: 24px;
        }

        .table-container {
            background-color: rgba(255, 255, 255, 0.5); /* Sigue siendo transparente */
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
            background-color: rgba(248, 250, 252, 0.7);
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
            border: 2px solid; /* Mantenemos el borde de 2px */
            transition: all 0.3s ease;
            display: inline-block;
            text-transform: uppercase;
            font-size: 10px;
        }

        .btn-edit-custom {
            background-color: #ffcc00;
            border-color: #ff9900;
            color: #1f2937;
        }
        .btn-edit-custom:hover {
            background-color: #ff9900;
            transform: scale(1.05);
        }

        .btn-delete-custom {
            background-color: #dc3545;
            border-color: #b02a37;
        }
        .btn-delete-custom:hover {
            background-color: #b02a37;
            transform: scale(1.05);
        }

        .btn-manage-custom {
            background-color: #28a745;
            border-color: #1e7e34;
            padding: 12px 24px;
            font-size: 12px;
        }
        .btn-manage-custom:hover {
            background-color: #1e7e34;
            transform: scale(1.05);
        }

        .btn-report-custom {
            background-color: #17a2b8;
            border-color: #138496;
            padding: 12px 24px;
            font-size: 12px;
        }
        .btn-report-custom:hover {
            background-color: #138496;
            transform: scale(1.05);
        }

        .btn-back-custom {
            background-color: #6c757d;
            border-color: #545b62;
            padding: 12px 24px;
            font-size: 12px;
        }
        .btn-back-custom:hover {
            background-color: #545b62;
            transform: scale(1.05);
        }

        /* Colores personalizados para los botones de carrito */
        .gaming-btn.btn-warning { /* Vaciar Carrito: Amarillo */
            background-color: #FFD700; /* Oro, un amarillo vibrante */
            border-color: #DAA520; /* Dorado oscuro */
            color: #333; /* Texto oscuro para mejor contraste */
        }
        .gaming-btn.btn-warning:hover {
            background-color: #DAA520;
        }

        .gaming-btn.btn-info { /* Volver al Catálogo: Rojo */
            background-color: #FF4500; /* Rojo Naranja, un rojo vivo */
            border-color: #CD3700; /* Rojo oscuro */
            color: white;
        }
        .gaming-btn.btn-info:hover {
            background-color: #CD3700;
        }

        .gaming-btn.btn-success { /* Proceder al Pago: Verde Claro */
            background-color: #32CD32; /* Verde Lima, un verde claro y brillante */
            border-color: #228B22; /* Verde bosque */
            color: white;
        }
        .gaming-btn.btn-success:hover {
            background-color: #228B22;
        }
        /* Fin de colores personalizados para botones de carrito */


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
        .error-message {
            background-color: rgba(220, 53, 69, 0.9);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            border: 2px solid #a71d2a;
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .gaming-btn {
                font-size: 8px;
                padding: 6px 12px;
            }
            
            .btn-manage-custom,
            .btn-report-custom,
            .btn-back-custom {
                padding: 8px 16px;
                font-size: 10px;
            }
            
            th, td {
                padding: 8px;
                font-size: 0.9rem;
            }
            
            h1 {
                font-size: 2rem;
            }
            .d-flex.justify-content-end.gap-3 {
                flex-direction: column;
                align-items: stretch;
            }
            .d-flex.justify-content-end.gap-3 > form,
            .d-flex.justify-content-end.gap-3 > a {
                width: 100%;
                margin-bottom: 8px;
            }
            .d-flex.justify-content-end.gap-3 button,
            .d-flex.justify-content-end.gap-3 a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>