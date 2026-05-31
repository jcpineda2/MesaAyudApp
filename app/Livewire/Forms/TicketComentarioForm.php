<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class TicketComentarioForm extends Form
{
    public ?int $tipo_comentario_id = null;

    public string $comentario = '';

    public bool $es_interno = false;

    public function rules(): array
    {
        return [
            'tipo_comentario_id' => [
                'required',
                'integer',
                'exists:tipos_comentario,id',
            ],
            'comentario' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
            'es_interno' => [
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
            'tipo_comentario_id.required' => 'Debe seleccionar el tipo de comentario.',
            'tipo_comentario_id.exists' => 'El tipo de comentario seleccionado no existe o no está disponible.',
            'comentario.required' => 'Debe ingresar el comentario.',
            'comentario.min' => 'El comentario debe tener al menos :min caracteres.',
            'comentario.max' => 'El comentario no debe superar :max caracteres.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'tipo_comentario_id' => 'tipo de comentario',
            'comentario' => 'comentario',
            'es_interno' => 'comentario interno',
        ];
    }

    public function resetear(): void
    {
        $this->reset();

        $this->tipo_comentario_id = null;
        $this->comentario = '';
        $this->es_interno = false;
    }
}
