<?php

namespace App\Livewire\Forms;

use App\Models\TicketEstado;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TicketEstadoForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public bool $es_estado_final = false;

    public int $orden = 1;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ticket_estados', 'codigo')->ignore($this->id),
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'es_estado_final' => [
                'boolean',
            ],
            'orden' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
            'es_activo' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'codigo' => 'código',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_estado_final' => 'estado final',
            'orden' => 'orden',
            'es_activo' => 'estado',
        ];
    }

    public function setTicketEstado(TicketEstado $ticketEstado): void
    {
        $this->id = $ticketEstado->id;
        $this->codigo = $ticketEstado->codigo;
        $this->nombre = $ticketEstado->nombre;
        $this->descripcion = $ticketEstado->descripcion;
        $this->es_estado_final = (bool) $ticketEstado->es_estado_final;
        $this->orden = (int) $ticketEstado->orden;
        $this->es_activo = (bool) $ticketEstado->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_estado_final = false;
        $this->orden = 1;
        $this->es_activo = true;
    }
}
