<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'videojuego_id', 
        'nombre_cliente',
        'cantidad',
        'precio', 
        'fecha_venta',
        'hora_venta',
    ];

    public function videojuego()
    {
        return $this->belongsTo(Videojuego::class, 'videojuego_id');
    }
}