<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class TicketCambioEstadoForm extends Form
{
    public ?int $estado_id = null;

    public ?string $observacion = null;

    public function rules(): array
    {
        return [
            'estado_id' => [
                'required',
                'integer',
                'exists:ticket_estados,id',
            ],
            'observacion' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'estado_id' => 'estado',
            'observacion' => 'observación',
        ];
    }

    public function resetear(): void
    {
        $this->reset();

        $this->estado_id = null;
        $this->observacion = null;
    }
}
