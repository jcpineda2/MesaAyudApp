<?php

namespace Database\Seeders;

use App\Models\TicketPrioridad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketPrioridadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prioridades = [
            [
                'codigo' => 'BAJA',
                'nombre' => 'Baja',
                'nivel' => 1,
                'color' => 'gray',
            ],
            [
                'codigo' => 'MEDIA',
                'nombre' => 'Media',
                'nivel' => 2,
                'color' => 'blue',
            ],
            [
                'codigo' => 'ALTA',
                'nombre' => 'Alta',
                'nivel' => 3,
                'color' => 'orange',
            ],
            [
                'codigo' => 'CRITICA',
                'nombre' => 'Crítica',
                'nivel' => 4,
                'color' => 'red',
            ],
        ];

        foreach ($prioridades as $prioridad) {
            TicketPrioridad::updateOrCreate(
                ['codigo' => $prioridad['codigo']],
                [
                    'nombre' => $prioridad['nombre'],
                    'nivel' => $prioridad['nivel'],
                    'color' => $prioridad['color'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
