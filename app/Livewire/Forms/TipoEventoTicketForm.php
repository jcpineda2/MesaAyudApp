<?php

namespace App\Livewire\Forms;

use App\Models\TipoEventoTicket;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TipoEventoTicketForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:70',
                Rule::unique('tipos_evento_ticket', 'codigo')->ignore($this->id),
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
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
            'es_activo' => 'estado',
        ];
    }

    public function setTipoEventoTicket(TipoEventoTicket $tipoEventoTicket): void
    {
        $this->id = $tipoEventoTicket->id;
        $this->codigo = $tipoEventoTicket->codigo;
        $this->nombre = $tipoEventoTicket->nombre;
        $this->descripcion = $tipoEventoTicket->descripcion;
        $this->es_activo = (bool) $tipoEventoTicket->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_activo = true;
    }
}
