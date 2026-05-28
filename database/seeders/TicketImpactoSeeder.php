<?php

namespace Database\Seeders;

use App\Models\TicketImpacto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketImpactoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $impactos = [
            [
                'codigo' => 'INDIVIDUAL',
                'nombre' => 'Individual',
                'descripcion' => 'Afecta a una sola persona.',
                'nivel' => 1,
            ],
            [
                'codigo' => 'AREA',
                'nombre' => 'Área',
                'descripcion' => 'Afecta a un área, unidad o departamento.',
                'nivel' => 2,
            ],
            [
                'codigo' => 'SEDE',
                'nombre' => 'Sede',
                'descripcion' => 'Afecta a una sede o ubicación completa.',
                'nivel' => 3,
            ],
            [
                'codigo' => 'ORGANIZACION',
                'nombre' => 'Organización',
                'descripcion' => 'Afecta a toda la organización o entidad.',
                'nivel' => 4,
            ],
        ];

        foreach ($impactos as $impacto) {
            TicketImpacto::updateOrCreate(
                ['codigo' => $impacto['codigo']],
                [
                    'nombre' => $impacto['nombre'],
                    'descripcion' => $impacto['descripcion'],
                    'nivel' => $impacto['nivel'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
