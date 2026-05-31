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
            'estado_id.required' => 'Debe seleccionar el nuevo estado del ticket.',
            'estado_id.exists' => 'El estado seleccionado no existe o no está disponible.',
            'observacion.max' => 'La observación no debe superar :max caracteres.',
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
