<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Ventas</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
            font-size: 10pt;
            margin: 40px;
        }
        h1, h2, h3 {
            color: #333;
            text-align: center;
            margin-bottom: 15px;
        }
        h1 { font-size: 20pt; }
        h2 { font-size: 16pt; border-bottom: 1px solid #eee; padding-bottom: 5px;}
        h3 { font-size: 12pt; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 30px;
            text-align: right;
            font-size: 14pt;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            color: #777;
        }
    </style>
</head>
<body>
    <h1>Reporte de Ventas de Videojuegos</h1>
    <p style="text-align: center;">Generado el: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>

    <h2>Resumen de Ventas por Videojuego</h2>
    <table>
        <thead>
            <tr>
                <th>Juego</th>
                <th class="text-right">Cantidad Total Vendida</th>
                <th class="text-right">Ingreso Total por Juego</th>
            </tr>
        </thead>
        <tbody>
            @forelse($resumenPorJuego as $item)
                <tr>
                    <td>{{ $item['titulo'] }}</td>
                    <td class="text-right">{{ $item['cantidad_total'] }} unidades</td>
                    <td class="text-right">${{ number_format($item['ingreso_total'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No hay datos de resumen de ventas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Detalle de Todas las Ventas</h2>
    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Juego</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total Ítem</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Hora</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $venta)
                <tr>
                    <td>{{ $venta->id }}</td>
                    {{-- Accede al título del videojuego a través de la relación 'videojuego' --}}
                    <td>{{ $venta->videojuego->titulo ?? 'N/A' }}</td>
                    <td>{{ $venta->cantidad }}</td>
                    <td class="text-right">${{ number_format($venta->precio, 2) }}</td>
                    <td class="text-right">${{ number_format($venta->precio * $venta->cantidad, 2) }}</td>
                    <td>{{ $venta->nombre_cliente }}</td>
                    <td>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y') }}</td>
                    <td>{{ $venta->hora_venta }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">No hay ventas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-section">
        <p>Gran Total de Ventas: ${{ number_format($totalGeneralVentas, 2) }}</p>
    </div>

    <div class="footer">
        Este es un reporte generado automáticamente por el sistema de gestión de videojuegos.
    </div>
</body>
</html>