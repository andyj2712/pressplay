<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Videojuego;
use App\Models\Venta;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Asegúrate de que esta línea es correcta si tu Dompdf está así
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Importar Facade Log

class CarritoController extends Controller
{
    /**
     * Muestra el contenido del carrito de compras.
     */
    public function ver()
    {
        $carrito = session()->get('carrito', []);
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('carrito.index', compact('carrito', 'total'));
    }

    /**
     * Agrega un videojuego al carrito o actualiza su cantidad (desde el catálogo).
     */
    public function agregar(Request $request, $id)
    {
        $videojuego = Videojuego::find($id);

        if (!$videojuego) {
            return redirect()->back()->with('error', 'Videojuego no encontrado.');
        }

        $cantidad = $request->input('cantidad', 1);

        if (!is_numeric($cantidad) || $cantidad <= 0) {
            return redirect()->back()->with('error', 'La cantidad debe ser un número positivo.');
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += $cantidad;
            $mensaje = 'Cantidad de "' . $videojuego->titulo . '" actualizada en el carrito.';
        } else {
            $carrito[$id] = [
                "nombre" => $videojuego->titulo,
                "cantidad" => $cantidad,
                "precio" => $videojuego->precio,
                "imagen" => $videojuego->imagen_url
            ];
            $mensaje = '"' . $videojuego->titulo . '" añadido al carrito.';
        }

        session()->put('carrito', $carrito);

        return redirect()->back()->with('success', $mensaje);
    }

    /**
     * Actualiza la cantidad de un artículo directamente en el carrito.
     */
    public function actualizarCantidad(Request $request, $id)
    {
        $cantidad = $request->input('cantidad');

        if (!is_numeric($cantidad) || $cantidad <= 0) {
            return redirect()->back()->with('error', 'La cantidad debe ser un número positivo.');
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            if ($cantidad == 0) {
                $nombreJuego = $carrito[$id]['nombre'];
                unset($carrito[$id]);
                $mensaje = 'Artículo "' . $nombreJuego . '" eliminado del carrito.';
            } else {
                $carrito[$id]['cantidad'] = $cantidad;
                $mensaje = 'Cantidad de "' . $carrito[$id]['nombre'] . '" actualizada.';
            }
            session()->put('carrito', $carrito);
            return redirect()->back()->with('success', $mensaje);
        }

        return redirect()->back()->with('error', 'Artículo no encontrado en el carrito para actualizar.');
    }


    /**
     * Elimina un ítem del carrito.
     */
    public function eliminar($id)
    {
        $carrito = session()->get('carrito');

        if (isset($carrito[$id])) {
            $nombreJuego = $carrito[$id]['nombre'];
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
            return redirect()->back()->with('success', '"' . $nombreJuego . '" eliminado del carrito.');
        }

        return redirect()->back()->with('error', 'Artículo no encontrado en el carrito.');
    }

    /**
     * Vacía todo el carrito.
     */
    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->back()->with('success', 'Tu carrito ha sido vaciado.');
    }

    /**
     * Procede al pago, registra la venta, genera la factura PDF y la almacena temporalmente.
     * Devuelve una URL para la descarga del PDF.
     */
    public function pagar(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return response()->json(['error' => 'El carrito está vacío. ¡No hay nada que pagar!'], 400);
        }

        // Validación del nombre del cliente
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
        ], [
            'nombre_cliente.required' => 'El nombre del cliente es obligatorio.',
            'nombre_cliente.string' => 'El nombre del cliente debe ser texto.',
            'nombre_cliente.max' => 'El nombre del cliente no puede exceder los 255 caracteres.',
        ]);

        $nombreCliente = $request->input('nombre_cliente'); // Obtener el nombre del cliente

        $totalVenta = 0;
        $itemsVenta = [];
        $fechaActual = Carbon::now();

        foreach ($carrito as $id => $item) {
            Venta::create([
                'videojuego_id' => $id,
                'nombre_cliente' => $nombreCliente, // Usar el nombre del cliente ingresado
                'cantidad' => $item['cantidad'],
                'precio' => $item['precio'],
                'fecha_venta' => $fechaActual->toDateString(),
                'hora_venta' => $fechaActual->toTimeString(),
            ]);
            $totalVenta += $item['precio'] * $item['cantidad'];
            $itemsVenta[] = $item;
        }

        session()->forget('carrito');

        $data = [
            'fecha' => $fechaActual->format('d/m/Y'),
            'hora' => $fechaActual->format('H:i:s'),
            'cliente' => $nombreCliente, // Pasar el nombre del cliente a la factura PDF
            'items' => $itemsVenta,
            'total' => $totalVenta,
        ];

        $urlDescarga = null;

        try {
            if (!view()->exists('Reportes.factura')) {
                throw new \Exception('La vista de la factura "Reportes.factura" no se encuentra.');
            }

            $pdf = Pdf::loadView('Reportes.factura', $data);
            $nombreFactura = 'factura_' . $fechaActual->format('Ymd_His') . '.pdf';
            $rutaGuardado = 'invoices/' . $nombreFactura;

            Storage::disk('public')->put($rutaGuardado, $pdf->output());

            $urlDescarga = Storage::url('invoices/' . $nombreFactura);

            Log::info('PDF generado y guardado exitosamente: ' . $rutaGuardado);
            Log::info('URL de descarga generada: ' . $urlDescarga);

        } catch (\Exception $e) {
            Log::error('Error al generar o guardar el PDF de la factura: ' . $e->getMessage());
            Log::error('Trace completo del error: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Error interno al generar la factura. ' . $e->getMessage()], 500);
        }

        return response()->json([
            'success' => '¡Gracias por tu compra! Tu pedido ha sido procesado y la factura descargada.',
            'download_url' => $urlDescarga,
            'redirect_url' => route('carrito.ver')
        ]);
    }
}