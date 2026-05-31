<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class TicketArchivoForm extends Form
{
    public $archivo = null;

    public function rules(): array
    {
        return [
            'archivo' => [
                'required',
                'file',
                'max:10240',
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
            'archivo.required' => 'Debe seleccionar un archivo para adjuntar.',
            'archivo.file' => 'El adjunto debe ser un archivo válido.',
            'archivo.max' => 'El archivo adjunto no debe superar los 10 MB.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'archivo' => 'archivo',
        ];
    }

    public function resetear(): void
    {
        $this->reset();

        $this->archivo = null;
    }
}
