<?php

namespace Database\Seeders;

use App\Models\TipoComentario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoComentarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            [
                'codigo' => 'COMENTARIO',
                'nombre' => 'Comentario',
                'descripcion' => 'Comentario general dentro del ticket.',
            ],
            [
                'codigo' => 'RESPUESTA',
                'nombre' => 'Respuesta',
                'descripcion' => 'Respuesta enviada al solicitante.',
            ],
            [
                'codigo' => 'NOTA_INTERNA',
                'nombre' => 'Nota interna',
                'descripcion' => 'Nota visible únicamente para el equipo de soporte.',
            ],
            [
                'codigo' => 'SOLUCION',
                'nombre' => 'Solución',
                'descripcion' => 'Comentario que describe la solución aplicada al ticket.',
            ],
            [
                'codigo' => 'CAMBIO_ESTADO',
                'nombre' => 'Cambio de estado',
                'descripcion' => 'Comentario asociado a un cambio de estado del ticket.',
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoComentario::updateOrCreate(
                ['codigo' => $tipo['codigo']],
                [
                    'nombre' => $tipo['nombre'],
                    'descripcion' => $tipo['descripcion'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
