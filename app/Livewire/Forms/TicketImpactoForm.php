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
            'codigo.required' => 'Debe ingresar el código del impacto.',
            'codigo.unique' => 'Ya existe un impacto con ese código.',
            'nombre.required' => 'Debe ingresar el nombre del impacto.',
            'nivel.required' => 'Debe ingresar el nivel del impacto.',
            'nivel.min' => 'El nivel del impacto debe ser como mínimo :min.',
            'nivel.max' => 'El nivel del impacto no debe ser mayor a :max.',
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
