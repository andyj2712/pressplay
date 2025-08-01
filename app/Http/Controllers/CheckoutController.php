<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Videojuego;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB; // ¡Añade esta línea!
use Carbon\Carbon;
use App\Http\Controllers\CarritoController; // Esta línea no es estrictamente necesaria a menos que uses CarritoController directamente aquí.

class CheckoutController extends Controller
{
    /**
     * Procesa el pago simulado, actualiza el stock de videojuegos y vacía el carrito.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function processPayment(Request $request)
    {
        // Obtener el carrito actual de la sesión
        $carrito = Session::get('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío. No se puede proceder al pago.');
        }

        // --- Iniciar una transacción de base de datos ---
        DB::beginTransaction(); // Ahora sin la barra invertida inicial, ya que está importado

        try {
            // Iterar sobre cada ítem en el carrito para actualizar el stock
            foreach ($carrito as $id_videojuego => $item) {
                // Buscar el videojuego en la base de datos por su ID
                $videojuego = Videojuego::find($id_videojuego);

                // Verificar si el videojuego existe
                if (!$videojuego) {
                    throw new \Exception("El videojuego '{$item['nombre']}' ya no está disponible en el inventario.");
                }

                // Verificar si hay suficiente stock disponible
                if ($videojuego->stock < $item['cantidad']) {
                    throw new \Exception("No hay suficiente stock para '{$item['nombre']}'. Stock disponible: {$videojuego->stock}.");
                }

                // Disminuir la cantidad de stock del videojuego
                $videojuego->decrement('stock', $item['cantidad']);
            }

            // Generar un número de orden simple para el mensaje de éxito
            $orderNumber = 'VENTA-' . Carbon::now()->format('YmdHis') . rand(100, 999);

            // Vaciar completamente el carrito de la sesión
            Session::forget('carrito');

            // Si todo el proceso fue exitoso, confirmar la transacción
            DB::commit(); // Ahora sin la barra invertida inicial

            // Redirigir al usuario de vuelta a la página del carrito
            return redirect()->route('carrito.index')->with('success', "¡Tu compra (#{$orderNumber}) en Press Play ha sido procesada con éxito! El carrito ha sido vaciado.");

        } catch (\Exception $e) {
            // Si ocurre algún error, revertir todos los cambios de la transacción
            DB::rollBack(); // Ahora sin la barra invertida inicial
            // Redirigir con un mensaje de error detallado
            return redirect()->back()->with('error', 'Error al procesar tu compra: ' . $e->getMessage());
        }
    }
}