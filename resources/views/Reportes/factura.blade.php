<!DOCTYPE html>
<html>
<head>
    <title>Factura de Compra</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
            font-size: 24px;
        }
        .details {
            margin-bottom: 20px;
        }
        .details p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            font-size: 14px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Factura de Compra</h1>
        <h2>Press Play</h2> {{-- AÑADIDO: Nombre de la tienda --}}
    </div>

    <div class="details">
        <p><strong>Fecha:</strong> {{ $fecha }}</p>
        <p><strong>Hora:</strong> {{ $hora }}</p>
        <p><strong>Cliente:</strong> {{ $cliente }}</p>
        <p><strong>Número de Factura:</strong> #{{ time() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td>{{ $item['nombre'] }}</td>
                <td>{{ $item['cantidad'] }}</td>
                <td>${{ number_format($item['precio'], 2) }}</td>
                <td>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total:</td>
                <td class="total">${{ number_format($total, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Gracias por su compra en **Press Play**.</p> {{-- ACTUALIZADO: Nombre de la tienda --}}
        <p>Dirección: Calle Falsa 123, Ciudad del Juego, País Virtual</p>
        <p>Teléfono: (503) 2233-4455 | Email: info@tutienda.com</p>
    </div>
</body>
</html>