<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Administrador;
use Illuminate\Support\Facades\Hash;
class AdministradorSeeder extends Seeder
{
    public function run()
    {
        Administrador::create([
            'usuario' => 'admin',
            'contraseña' => bcrypt('12345'),
        ]);
        Administrador::create([
            'usuario' => 'oscar',
            'contraseña' => bcrypt('itca2025'),
        ]);
        Administrador::create([
            'usuario' => 'anderson',
            'contraseña' => bcrypt('andxrsn16'),
        ]);
        Administrador::create([
            'usuario' => 'miguel',
            'contraseña' => bcrypt('12345'),
        ]);
        Administrador::create([
            'usuario' => 'jonathan',
            'contraseña' => bcrypt('itca2025'),
        ]);
    }
}
