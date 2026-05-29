<?php

namespace App\Livewire\Forms;

use App\Models\TicketImpacto;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TicketImpactoForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public int $nivel = 1;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ticket_impactos', 'codigo')->ignore($this->id),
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
            'es_activo' => 'estado',
        ];
    }

    public function setTicketImpacto(TicketImpacto $ticketImpacto): void
    {
        $this->id = $ticketImpacto->id;
        $this->codigo = $ticketImpacto->codigo;
        $this->nombre = $ticketImpacto->nombre;
        $this->descripcion = $ticketImpacto->descripcion;
        $this->nivel = (int) $ticketImpacto->nivel;
        $this->es_activo = (bool) $ticketImpacto->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->nivel = 1;
        $this->es_activo = true;
    }
}
