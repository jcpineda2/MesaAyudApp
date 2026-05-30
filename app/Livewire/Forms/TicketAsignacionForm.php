<?php

namespace App\Livewire\Forms;

use App\Models\TicketAsignacion;
use Livewire\Form;

class TicketAsignacionForm extends Form
{
    public ?int $id = null;

    public ?int $equipo_soporte_id = null;

    public ?int $usuario_asignado_id = null;

    public ?string $observacion = null;

    public bool $es_activa = true;

    public function rules(): array
    {
        return [
            'equipo_soporte_id' => [
                'required',
                'integer',
                'exists:equipos_soporte,id',
            ],
            'usuario_asignado_id' => [
                'nullable',
                'integer',
                'exists:usuarios,id',
            ],
            'observacion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'es_activa' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'equipo_soporte_id' => 'equipo de soporte',
            'usuario_asignado_id' => 'usuario asignado',
            'observacion' => 'observación',
            'es_activa' => 'asignación activa',
        ];
    }

    public function setTicketAsignacion(TicketAsignacion $ticketAsignacion): void
    {
        $this->id = $ticketAsignacion->id;
    $this->equipo_soporte_id = $ticketAsignacion->equipo_soporte_id;
        $this->usuario_asignado_id = $ticketAsignacion->usuario_asignado_id;
        $this->observacion = $ticketAsignacion->observacion;
        $this->es_activa = (bool) $ticketAsignacion->es_activa;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->equipo_soporte_id = null;
        $this->usuario_asignado_id = null;
        $this->observacion = null;
        $this->es_activa = true;
    }
}
