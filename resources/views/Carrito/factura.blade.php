<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura de Compra - Press Play</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            color: #333;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 14px;
            line-height: 20px;
            color: #555;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        .invoice-box table td {
            padding: 8px;
            vertical-align: top;
        }
        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            font-size: 30px;
            line-height: 30px;
            color: #333;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            padding: 8px;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td{
            border-bottom: 1px solid #eee;
            padding: 8px;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
            padding: 8px;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .mt-4 {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table>
            <tr class="top">
                <td colspan="4">
                    <table>
                        <tr>
                            <td class="title">
                                <h3>Press Play</h3>
                            </td>
                            <td>
                                Factura #: **[GENERAR_NUMERO_FACTURA]**<br>
                                Fecha: **{{ \Carbon\Carbon::now()->format('d/m/Y') }}**<br>
                                Vencimiento: **{{ \Carbon\Carbon::now()->addDays(2)->format('d/m/Y') }}**
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="4">
                    <table>
                        <tr>
                            <td>
                                **Press Play**<br>
                                Ciudad Santa Tecla<br>
                                El Salvador<br>
                                Tel: [Tu Teléfono] | Email: [Tu Email]
                            </td>
                            <td>
                                **Facturar a:**<br>
                                **{{ Auth::user()->name ?? 'Cliente Web' }}**<br>
                                {{ Auth::user()->email ?? 'Correo del Cliente' }}<br>
                                </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Método de Pago</td>
                <td colspan="3">Información Adicional</td>
            </tr>
            <tr class="details">
                <td>Transferencia Bancaria / Tarjeta de Crédito</td>
                <td colspan="3">Contactar para detalles de pago</td>
            </tr>

            <tr class="heading">
                <td>Item</td>
                <td class="text-center">Cantidad</td>
                <td class="text-right">Precio Unitario</td>
                <td class="text-right">Subtotal</td>
            </tr>

            @php $total = 0; @endphp
            @if (!empty($carrito))
                @foreach ($carrito as $id => $item)
                    @php
                        $subtotal = $item['precio'] * $item['cantidad'];
                        $total += $subtotal;
                    @endphp
                    <tr class="item {{ $loop->last ? 'last' : '' }}">
                        <td>{{ $item['nombre'] }}</td>
                        <td class="text-center">{{ $item['cantidad'] }}</td>
                        <td class="text-right">${{ number_format($item['precio'], 2) }}</td>
                        <td class="text-right">${{ number_format($subtotal, 2) }}</td>
                    </tr>
                @endforeach
            @else
                <tr class="item last">
                    <td colspan="4" class="text-center">El carrito está vacío.</td>
                </tr>
            @endif

            <tr class="total">
                <td colspan="3"></td>
                <td class="text-right">
                   Total: ${{ number_format($total, 2) }}
                </td>
            </tr>
        </table>

        <div class="mt-4">
            <p>Gracias por tu compra en Press Play. ¡Esperamos verte de nuevo!</p>
            <p class="text-center">Esta es una factura generada automáticamente y es válida sin firma ni sello.</p>
        </div>
    </div>
</body>
</html>