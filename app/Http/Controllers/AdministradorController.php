<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrador;
use App\Models\Venta; // Asegúrate de importar tu modelo Venta
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
// Si usas Dompdf aquí, asegúrate de que esté importado. (Para el reporte, no para eliminar)
// use Barryvdh\DomPDF\Facade\Pdf; // Solo si este controlador genera PDFs.
use Illuminate\Support\Facades\Log; // Importar Log para errores

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource (Dashboard for administrators).
     * Muestra el panel principal del administrador con las ventas.
     */
    public function index()
    {
        $ventas = Venta::with('videojuego') // Carga los datos del videojuego relacionado
                       ->orderBy('fecha_venta', 'desc') // Ordenar por fecha
                       ->orderBy('hora_venta', 'desc')   // Luego por hora
                       ->get(); // Obtener todos los resultados

        return view('administrador.index', compact('ventas'));
    }

    /**
     * Show the administrator login form.
     */
    public function show()
    {
        return view('administrador.login');
    }

    /**
     * Handle an administrator login attempt.
     */
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'contraseña' => 'required|string',
        ]);

        $credentials = [
            'usuario' => $request->usuario,
            'password' => $request->contraseña,
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('administrador.index'));
        }

        throw ValidationException::withMessages([
            'login_error' => 'Datos incorrectos. Por favor, verifica tu nombre de usuario y contraseña.',
        ])->redirectTo(route('administrador.login'));
    }

    /**
     * Log the administrator out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('administrador.login');
    }

    /**
     * Elimina una venta específica del registro.
     */
    public function destroy(Venta $venta) // Laravel Route Model Binding
    {
        try {
            $venta->delete();
            return redirect()->route('administrador.index')->with('success', 'Venta eliminada exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar venta (AdminController): ' . $e->getMessage());
            return redirect()->route('administrador.index')->with('error', 'No se pudo eliminar la venta.');
        }
    }

    // Si tenías un método 'ventas()' vacío o si lo usabas para algo más, ahora 'index()' lo cubre.
    // Si necesitas un método para editar ventas que no sea el CRUD completo, lo definirías aquí.
    // public function editVenta(Venta $venta) { ... }
}