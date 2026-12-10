<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PerfilSeeder::class);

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
