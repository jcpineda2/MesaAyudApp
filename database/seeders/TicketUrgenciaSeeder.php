<?php

namespace Database\Seeders;

use App\Models\TicketUrgencia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketUrgenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $urgencias = [
            [
                'codigo' => 'BAJA',
                'nombre' => 'Baja',
                'descripcion' => 'Puede atenderse sin urgencia inmediata.',
                'nivel' => 1,
            ],
            [
                'codigo' => 'MEDIA',
                'nombre' => 'Media',
                'descripcion' => 'Debe atenderse en un plazo razonable.',
                'nivel' => 2,
            ],
            [
                'codigo' => 'ALTA',
                'nombre' => 'Alta',
                'descripcion' => 'Requiere atención prioritaria.',
                'nivel' => 3,
            ],
            [
                'codigo' => 'INMEDIATA',
                'nombre' => 'Inmediata',
                'descripcion' => 'Requiere atención inmediata.',
                'nivel' => 4,
            ],
        ];

        foreach ($urgencias as $urgencia) {
            TicketUrgencia::updateOrCreate(
                ['codigo' => $urgencia['codigo']],
                [
                    'nombre' => $urgencia['nombre'],
                    'descripcion' => $urgencia['descripcion'],
                    'nivel' => $urgencia['nivel'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
