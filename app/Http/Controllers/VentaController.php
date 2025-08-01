<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta; // Tu modelo Venta
use App\Models\Videojuego; // Tu modelo Videojuego (para validar stock si lo necesitas)
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB; // Para transacciones si se necesitan
use Illuminate\Support\Facades\Log; // ¡Añade esta línea!

class VentaController extends Controller
{
    /**
     * Procesa la compra desde el carrito y registra las ventas.
     * Este método será llamado desde el CarritoController.
     */
    public function procesarCompraDesdeCarrito(Request $request)
    {
        $carrito = Session::get('carrito');

        if (!$carrito || count($carrito) == 0) {
            return redirect()->route('carrito.ver')->with('error', 'Tu carrito está vacío. No se puede procesar la compra.');
        }

        // Asumiendo un nombre de cliente. Puedes pasarlo desde el formulario de pago
        // o si tienes sistema de usuarios, usar auth()->user()->name.
        $nombreCliente = 'Cliente Invitado'; // Ejemplo. Puedes añadir un input en el formulario de pago.
        // Si necesitas validar datos del cliente, hazlo aquí.

        DB::beginTransaction(); // Iniciar una transacción para asegurar la integridad de los datos

        try {
            foreach ($carrito as $id_videojuego => $item) {
                // Opcional: Verificar stock antes de guardar la venta
                // $videojuego = Videojuego::find($id_videojuego);
                // if (!$videojuego || $videojuego->stock < $item['cantidad']) {
                //     DB::rollBack(); // Deshacer si no hay suficiente stock
                //     return redirect()->route('carrito.ver')->with('error', 'Stock insuficiente para el videojuego: ' . $item['nombre']);
                // }

                Venta::create([
                    'videojuego_id' => $id_videojuego,
                    'nombre_cliente' => $nombreCliente,
                    'cantidad' => $item['cantidad'],
                    'precio' => $item['precio'], // Precio unitario del videojuego en el carrito
                    'fecha_venta' => Carbon::now()->toDateString(),
                    'hora_venta' => Carbon::now()->toTimeString(),
                ]);

                // Opcional: Decrementar stock después de registrar la venta
                // if ($videojuego) {
                //     $videojuego->decrement('stock', $item['cantidad']);
                // }
            }

            DB::commit(); // Confirmar la transacción
            Session::forget('carrito'); // Vaciar el carrito

            return redirect()->route('carrito.ver')->with('success', '¡Gracias por tu compra! Tu pedido ha sido procesado y registrado.');

        } catch (\Exception $e) {
            DB::rollBack(); // Deshacer la transacción en caso de error
            Log::error('Error al procesar la compra desde carrito: ' . $e->getMessage());
            return redirect()->route('carrito.ver')->with('error', 'Error al procesar tu compra. Por favor, inténtalo de nuevo. Detalles: ' . $e->getMessage());
        }
    }
    

    // Este método podría ser para mostrar las ventas a un usuario específico si hubiera un historial de compras
    // public function index()
    // {
    //     // Lógica para mostrar ventas al cliente (no al admin)
    // }

    // Otros métodos CRUD para ventas si los necesitas desde un panel de gestión general
}