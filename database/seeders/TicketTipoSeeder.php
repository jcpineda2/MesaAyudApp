<?php

namespace Database\Seeders;

use App\Models\TicketTipo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketTipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            [
                'codigo' => 'INCIDENTE',
                'nombre' => 'Incidente',
            ],
            [
                'codigo' => 'REQUERIMIENTO',
                'nombre' => 'Requerimiento',
            ],
            [
                'codigo' => 'CONSULTA',
                'nombre' => 'Consulta',
            ],
            [
                'codigo' => 'CAMBIO',
                'nombre' => 'Cambio',
            ],
            [
                'codigo' => 'PROBLEMA',
                'nombre' => 'Problema',
            ],
        ];

        foreach ($tipos as $tipo) {
            TicketTipo::query()->updateOrCreate(
                ['codigo' => $tipo['codigo']],
                [
                    'nombre' => $tipo['nombre'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
