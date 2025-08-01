<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\AdministradorController; 
use App\Http\Controllers\CompraReporteController;
use App\Http\Controllers\VentaReporteController;
use App\Http\Controllers\CarritoController;



Route::get('/', function () {
    return view('welcome');
});

// ==========================
// Autenticación de Administrador
// ==========================
Route::get('/administrador/login', [AdministradorController::class, 'show'])->name('administrador.login');
Route::post('/administrador/login', [AdministradorController::class, 'login'])->name('administrador.login.post');
Route::post('/administrador/logout', [AdministradorController::class, 'logout'])->name('administrador.logout');

// Ruta para generar el reporte de ventas
Route::get('/administrador/reporte/ventas', [VentaReporteController::class, 'generar'])->name('admin.ventas.reporte');


// ==========================
// Panel de Administrador 
// ==========================
Route::middleware('auth:admin')->prefix('administrador')->group(function () {
    // Dashboard principal del administrador (Aquí se muestran las ventas)
    Route::get('/', [AdministradorController::class, 'index'])->name('administrador.index');

    
    // Gestión de Ventas (Eliminar)
    Route::delete('/ventas/{venta}', [AdministradorController::class, 'destroy'])->name('admin.ventas.destroy'); // <-- ¡CORRECCIÓN CLAVE AQUÍ!

    // Gestión de Videojuegos (CRUD)
    Route::get('/videojuegos', [VideojuegoController::class, 'indexAdmin'])->name('admin.videojuegos.index');
    Route::get('videojuegos/create', [VideojuegoController::class, 'create'])->name('admin.videojuegos.create');
    Route::post('/videojuegos', [VideojuegoController::class, 'store'])->name('admin.videojuegos.store');
    Route::get('/videojuegos/{id}/edit', [VideojuegoController::class, 'edit'])->name('admin.videojuegos.edit');
    Route::put('/videojuegos/{id}', [VideojuegoController::class, 'update'])->name('admin.videojuegos.update');
    Route::delete('/videojuegos/{id}', [VideojuegoController::class, 'destroy'])->name('admin.videojuegos.destroy');

});


// ==========================
// Catálogo Público (Usuarios)
// ==========================
Route::get('/catalogo', [VideojuegoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/compra/{id}', [VideojuegoController::class, 'compraDesdeCatalogo'])->name('catalogo.compra');


// ==========================
// Rutas del Carrito de Compras
// ==========================
Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito.ver');
Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::put('/carrito/actualizar/{id}', [CarritoController::class, 'actualizarCantidad'])->name('carrito.actualizar');
Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::delete('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
Route::post('/carrito/pagar', [CarritoController::class, 'pagar'])->name('carrito.pagar');


// REPORTE DE VENTAS
Route::get('/admin/ventas/reporte', [VentaReporteController::class, 'generar'])->name('admin.ventas.reporte');