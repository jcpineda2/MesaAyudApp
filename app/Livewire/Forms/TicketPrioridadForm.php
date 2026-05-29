<?php

namespace App\Livewire\Forms;

use App\Models\TicketPrioridad;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TicketPrioridadForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public int $nivel = 1;

    public ?string $color = null;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ticket_prioridades', 'codigo')->ignore($this->id),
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
            'nivel' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],
            'color' => [
                'nullable',
                'string',
                'max:30',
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
            'nivel' => 'nivel',
            'color' => 'color',
            'es_activo' => 'estado',
        ];
    }

    public function setTicketPrioridad(TicketPrioridad $ticketPrioridad): void
    {
        $this->id = $ticketPrioridad->id;
        $this->codigo = $ticketPrioridad->codigo;
        $this->nombre = $ticketPrioridad->nombre;
        $this->descripcion = $ticketPrioridad->descripcion;
        $this->nivel = (int) $ticketPrioridad->nivel;
        $this->color = $ticketPrioridad->color;
        $this->es_activo = (bool) $ticketPrioridad->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->nivel = 1;
        $this->color = null;
        $this->es_activo = true;
    }
}
