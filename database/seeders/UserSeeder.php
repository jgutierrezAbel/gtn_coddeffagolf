<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usuario::firstOrCreate(
            ['correo' => 'admin@coddeffagolf.org'],
            [
                'perfil_id' => 1,
                'nombre' => 'Admin Test',
                'password' => 'password123',
                'estado' => 'activo',
            ]
        );
    }
}
