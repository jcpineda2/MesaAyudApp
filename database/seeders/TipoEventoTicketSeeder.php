<?php

namespace Database\Seeders;

use App\Models\TipoEventoTicket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoEventoTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventos = [
            [
                'codigo' => 'CREADO',
                'nombre' => 'Ticket creado',
                'descripcion' => 'El ticket fue registrado en el sistema.',
            ],
            [
                'codigo' => 'ASIGNADO',
                'nombre' => 'Ticket asignado',
                'descripcion' => 'El ticket fue asignado a un equipo o técnico.',
            ],
            [
                'codigo' => 'REASIGNADO',
                'nombre' => 'Ticket reasignado',
                'descripcion' => 'El ticket fue reasignado a otro equipo o técnico.',
            ],
            [
                'codigo' => 'CAMBIO_ESTADO',
                'nombre' => 'Cambio de estado',
                'descripcion' => 'El ticket cambió de estado.',
            ],
            [
                'codigo' => 'COMENTARIO_AGREGADO',
                'nombre' => 'Comentario agregado',
                'descripcion' => 'Se agregó un comentario al ticket.',
            ],
            [
                'codigo' => 'ADJUNTO_AGREGADO',
                'nombre' => 'Adjunto agregado',
                'descripcion' => 'Se agregó un archivo adjunto al ticket.',
            ],
            [
                'codigo' => 'PRIORIDAD_CAMBIADA',
                'nombre' => 'Prioridad cambiada',
                'descripcion' => 'Se modificó la prioridad del ticket.',
            ],
            [
                'codigo' => 'CATEGORIA_CAMBIADA',
                'nombre' => 'Categoría cambiada',
                'descripcion' => 'Se modificó la categoría del ticket.',
            ],
            [
                'codigo' => 'TICKET_REABIERTO',
                'nombre' => 'Ticket reabierto',
                'descripcion' => 'El ticket fue reabierto luego de haber sido resuelto o cerrado.',
            ],
            [
                'codigo' => 'TICKET_CERRADO',
                'nombre' => 'Ticket cerrado',
                'descripcion' => 'El ticket fue cerrado.',
            ],
            [
                'codigo' => 'TICKET_CANCELADO',
                'nombre' => 'Ticket cancelado',
                'descripcion' => 'El ticket fue cancelado.',
            ],
        ];

        foreach ($eventos as $evento) {
            TipoEventoTicket::updateOrCreate(
                ['codigo' => $evento['codigo']],
                [
                    'nombre' => $evento['nombre'],
                    'descripcion' => $evento['descripcion'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
