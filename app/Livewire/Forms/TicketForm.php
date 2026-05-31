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

    public function messages(): array
    {
        return [
            'required' => 'Debe completar el campo :attribute.',
            'integer' => 'El campo :attribute debe ser un número entero válido.',
            'exists' => 'El valor seleccionado para :attribute no es válido.',
            'string' => 'El campo :attribute debe ser texto.',
            'email' => 'Debe ingresar un correo electrónico válido.',
            'boolean' => 'El campo :attribute debe ser verdadero o falso.',
            'array' => 'El campo :attribute debe ser una lista válida.',
            'min' => 'El campo :attribute debe ser como mínimo :min.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'unique' => 'Ya existe un registro con este :attribute.',
            'confirmed' => 'La confirmación de :attribute no coincide.',
            'file' => 'Debe subir un archivo válido.',
            'not_in' => 'El campo :attribute no puede seleccionarse a sí mismo.',
            'organizacion_id.required' => 'Debe seleccionar una organización.',
            'organizacion_id.exists' => 'La organización seleccionada no existe o no está disponible.',
            'sede_id.exists' => 'La sede seleccionada no existe o no está disponible.',
            'departamento_id.exists' => 'El departamento seleccionado no existe o no está disponible.',
            'solicitante_persona_id.required' => 'Debe seleccionar la persona solicitante.',
            'solicitante_persona_id.exists' => 'La persona solicitante seleccionada no existe o no está disponible.',
            'tipo_id.required' => 'Debe seleccionar el tipo de ticket.',
            'tipo_id.exists' => 'El tipo de ticket seleccionado no existe o no está disponible.',
            'categoria_id.exists' => 'La categoría seleccionada no existe o no está disponible.',
            'estado_id.required' => 'Debe seleccionar el estado inicial del ticket.',
            'estado_id.exists' => 'El estado seleccionado no existe o no está disponible.',
            'prioridad_id.required' => 'Debe seleccionar la prioridad del ticket.',
            'prioridad_id.exists' => 'La prioridad seleccionada no existe o no está disponible.',
            'impacto_id.exists' => 'El impacto seleccionado no existe o no está disponible.',
            'urgencia_id.exists' => 'La urgencia seleccionada no existe o no está disponible.',
            'asunto.required' => 'Debe ingresar el asunto del ticket.',
            'asunto.max' => 'El asunto no debe superar :max caracteres.',
            'descripcion.required' => 'Debe ingresar la descripción del ticket.',
            'descripcion.max' => 'La descripción del ticket no debe superar :max caracteres.',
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
