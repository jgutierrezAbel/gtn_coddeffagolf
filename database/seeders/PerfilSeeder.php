<?php

namespace Database\Seeders;

use App\Models\Perfil;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perfiles = [
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Gestiona el sistema y sus usuarios',
            ],
            [
                'nombre' => 'Coordinador',
                'descripcion' => 'Gestiona y supervisa proyectos',
            ],
            [
                'nombre' => 'Responsable',
                'descripcion' => 'Actualiza actividades y registra avances',
            ],
        ];

        foreach ($perfiles as $perfil) {
            Perfil::firstOrCreate(
                ['nombre' => $perfil['nombre']],
                ['descripcion' => $perfil['descripcion']]
            );
        }
    }
}
