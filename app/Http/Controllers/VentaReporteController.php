<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaReporteController extends Controller
{
    public function generar()
    {
        $ventas = Venta::with('videojuego')
                       ->orderBy('fecha_venta', 'asc')
                       ->orderBy('hora_venta', 'asc')
                       ->get();

        $totalGeneralVentas = $ventas->sum(function($venta) {
            return $venta->precio * $venta->cantidad;
        });

        $resumenPorJuego = $ventas->groupBy('videojuego_id')->map(function ($items, $videojuego_id) {
            $videojuego = $items->first()->videojuego; 
            return [
                'titulo' => $videojuego->titulo ?? 'Juego Desconocido',
                'cantidad_total' => $items->sum('cantidad'),
                'ingreso_total' => $items->sum(function ($item) {
                    return $item->precio * $item->cantidad;
                }),
            ];
        })->sortByDesc('ingreso_total');

        $reporteNombre = 'Reporte_Ventas_' . Carbon::now()->format('Ymd_His') . '.pdf';

        // ¡CORRECCIÓN APLICADA AQUÍ! Cambiado de 'reporte.venta' a 'Reportes.ventas'
$pdf = Pdf::loadView('Reportes.venta', compact('ventas', 'totalGeneralVentas', 'resumenPorJuego'));
        return $pdf->download($reporteNombre);
    }
    
}