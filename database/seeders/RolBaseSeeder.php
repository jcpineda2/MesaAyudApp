<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolBaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'nombre_rol' => 'Super Administrador',
                'es_sistema' => true,
            ],
            [
                'nombre_rol' => 'Administrador',
                'es_sistema' => true,
            ],
            [
                'nombre_rol' => 'Supervisor Mesa de Ayuda',
                'es_sistema' => true,
            ],
            [
                'nombre_rol' => 'Técnico Soporte',
                'es_sistema' => true,
            ],
            [
                'nombre_rol' => 'Solicitante',
                'es_sistema' => true,
            ],
            [
                'nombre_rol' => 'Auditor',
                'es_sistema' => true,
            ],
        ];

        foreach ($roles as $rol) {
            Rol::query()->updateOrCreate(
                [
                    'organizacion_id' => null,
                    'nombre_rol' => $rol['nombre'],
                ],
                [
                    'es_sistema' => $rol['es_sistema'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
