<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videojuego extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'precio', 'genero', 'desarrollador', 'descripcion', 'clasificacion','imagen_url',];

    public function ventas()
    {
    return $this->hasMany(Venta::class);
    }

}

