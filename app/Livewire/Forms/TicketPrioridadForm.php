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
            'codigo.required' => 'Debe ingresar el código de la prioridad.',
            'codigo.unique' => 'Ya existe una prioridad con ese código.',
            'nombre.required' => 'Debe ingresar el nombre de la prioridad.',
            'nivel.required' => 'Debe ingresar el nivel de la prioridad.',
            'nivel.min' => 'El nivel de la prioridad debe ser como mínimo :min.',
            'nivel.max' => 'El nivel de la prioridad no debe ser mayor a :max.',
            'color.max' => 'El color no debe superar :max caracteres.',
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
