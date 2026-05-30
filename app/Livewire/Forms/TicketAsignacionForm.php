<?php

namespace App\Livewire\Forms;

use App\Models\TicketAsignacion;
use Livewire\Form;

class TicketAsignacionForm extends Form
{
    public ?int $id = null;

    public ?int $equipo_soporte_id = null;

    public ?int $tecnico_usuario_id = null;

    public ?string $motivo_liberacion = null;

    public bool $es_asignacion_actual = true;

    public function rules(): array
    {
        return [
            'equipo_soporte_id' => [
                'required',
                'integer',
                'exists:equipos_soporte,id',
            ],
            'tecnico_usuario_id' => [
                'nullable',
                'integer',
                'exists:usuarios,id',
            ],
            'motivo_liberacion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'es_asignacion_actual' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'equipo_soporte_id' => 'equipo de soporte',
            'tecnico_usuario_id' => 'técnico asignado',
            'motivo_liberacion' => 'motivo de liberación',
            'es_asignacion_actual' => 'asignación actual',
        ];
    }

    public function setTicketAsignacion(TicketAsignacion $ticketAsignacion): void
    {
        $this->id = $ticketAsignacion->id;
        $this->equipo_soporte_id = $ticketAsignacion->equipo_soporte_id;
        $this->tecnico_usuario_id = $ticketAsignacion->tecnico_usuario_id;
        $this->motivo_liberacion = $ticketAsignacion->motivo_liberacion;
        $this->es_asignacion_actual = (bool) $ticketAsignacion->es_asignacion_actual;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->equipo_soporte_id = null;
        $this->tecnico_usuario_id = null;
        $this->motivo_liberacion = null;
        $this->es_asignacion_actual = true;
    }
}
