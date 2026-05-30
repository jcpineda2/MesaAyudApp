<?php

namespace App\Livewire\Forms;

use App\Models\Ticket;
use Livewire\Form;

class TicketForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public ?int $sede_id = null;

    public ?int $departamento_id = null;

    public ?int $solicitante_persona_id = null;

    public ?int $tipo_id = null;

    public ?int $categoria_id = null;

    public ?int $estado_id = null;

    public ?int $prioridad_id = null;

    public ?int $impacto_id = null;

    public ?int $urgencia_id = null;

    public string $asunto = '';

    public string $descripcion = '';

    public function rules(): array
    {
        return [
            'organizacion_id' => [
                'required',
                'integer',
                'exists:organizaciones,id',
            ],
            'sede_id' => [
                'nullable',
                'integer',
                'exists:sedes,id',
            ],
            'departamento_id' => [
                'nullable',
                'integer',
                'exists:departamentos,id',
            ],
            'solicitante_persona_id' => [
                'required',
                'integer',
                'exists:personas,id',
            ],
            'tipo_id' => [
                'required',
                'integer',
                'exists:ticket_tipos,id',
            ],
            'categoria_id' => [
                'nullable',
                'integer',
                'exists:ticket_categorias,id',
            ],
            'estado_id' => [
                'required',
                'integer',
                'exists:ticket_estados,id',
            ],
            'prioridad_id' => [
                'required',
                'integer',
                'exists:ticket_prioridades,id',
            ],
            'impacto_id' => [
                'nullable',
                'integer',
                'exists:ticket_impactos,id',
            ],
            'urgencia_id' => [
                'nullable',
                'integer',
                'exists:ticket_urgencias,id',
            ],
            'asunto' => [
                'required',
                'string',
                'max:200',
            ],
            'descripcion' => [
                'required',
                'string',
                'max:5000',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'sede_id' => 'sede',
            'departamento_id' => 'departamento',
            'solicitante_persona_id' => 'solicitante',
            'tipo_id' => 'tipo de ticket',
            'categoria_id' => 'categoría',
            'estado_id' => 'estado',
            'prioridad_id' => 'prioridad',
            'impacto_id' => 'impacto',
            'urgencia_id' => 'urgencia',
            'asunto' => 'asunto',
            'descripcion' => 'descripción',
        ];
    }

    public function setTicket(Ticket $ticket): void
    {
        $this->id = $ticket->id;
        $this->organizacion_id = $ticket->organizacion_id;
        $this->sede_id = $ticket->sede_id;
        $this->departamento_id = $ticket->departamento_id;
        $this->solicitante_persona_id = $ticket->solicitante_persona_id;
        $this->tipo_id = $ticket->tipo_id;
        $this->categoria_id = $ticket->categoria_id;
        $this->estado_id = $ticket->estado_id;
        $this->prioridad_id = $ticket->prioridad_id;
        $this->impacto_id = $ticket->impacto_id;
        $this->urgencia_id = $ticket->urgencia_id;
        $this->asunto = $ticket->asunto;
        $this->descripcion = $ticket->descripcion;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->sede_id = null;
        $this->departamento_id = null;
        $this->solicitante_persona_id = null;
        $this->tipo_id = null;
        $this->categoria_id = null;
        $this->estado_id = null;
        $this->prioridad_id = null;
        $this->impacto_id = null;
        $this->urgencia_id = null;
        $this->asunto = '';
        $this->descripcion = '';
    }
}
