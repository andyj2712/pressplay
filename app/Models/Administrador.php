<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Administrador extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'usuario',
        'contraseña', 
    ];

    protected $hidden = [
        'contraseña', 
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->contraseña; 
    }

}
