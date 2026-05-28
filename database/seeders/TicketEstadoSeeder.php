<?php

namespace Database\Seeders;

use App\Models\TicketEstado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketEstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            [
                'codigo' => 'ABIERTO',
                'nombre' => 'Abierto',
                'es_estado_final' => false,
                'orden' => 1,
            ],
            [
                'codigo' => 'EN_REVISION',
                'nombre' => 'En revisión',
                'es_estado_final' => false,
                'orden' => 2,
            ],
            [
                'codigo' => 'ASIGNADO',
                'nombre' => 'Asignado',
                'es_estado_final' => false,
                'orden' => 3,
            ],
            [
                'codigo' => 'EN_PROCESO',
                'nombre' => 'En proceso',
                'es_estado_final' => false,
                'orden' => 4,
            ],
            [
                'codigo' => 'EN_ESPERA_SOLICITANTE',
                'nombre' => 'En espera del solicitante',
                'es_estado_final' => false,
                'orden' => 5,
            ],
            [
                'codigo' => 'EN_ESPERA_PROVEEDOR',
                'nombre' => 'En espera de proveedor',
                'es_estado_final' => false,
                'orden' => 6,
            ],
            [
                'codigo' => 'RESUELTO',
                'nombre' => 'Resuelto',
                'es_estado_final' => false,
                'orden' => 7,
            ],
            [
                'codigo' => 'CERRADO',
                'nombre' => 'Cerrado',
                'es_estado_final' => true,
                'orden' => 8,
            ],
            [
                'codigo' => 'CANCELADO',
                'nombre' => 'Cancelado',
                'es_estado_final' => true,
                'orden' => 9,
            ],
            [
                'codigo' => 'REABIERTO',
                'nombre' => 'Reabierto',
                'es_estado_final' => false,
                'orden' => 10,
            ],
        ];

        foreach ($estados as $estado) {
            TicketEstado::updateOrCreate(
                ['codigo' => $estado['codigo']],
                [
                    'nombre' => $estado['nombre'],
                    'es_estado_final' => $estado['es_estado_final'],
                    'orden' => $estado['orden'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
