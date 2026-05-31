<?php

namespace App\Livewire\Forms;

use App\Models\Organizacion;
use Illuminate\Validation\Rule;
use Livewire\Form;

class OrganizacionForm extends Form
{
    public ?int $id = null;

    public string $nombre = '';

    public ?string $email = null;

    public ?string $telefono = null;

    public bool $es_activa = true;

    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('organizaciones', 'nombre')->ignore($this->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:50',
            ],
            'es_activa' => [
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
            'nombre.required' => 'Debe ingresar el nombre de la organización.',
            'nombre.unique' => 'Ya existe una organización con ese nombre.',
            'email.email' => 'Debe ingresar un correo electrónico válido para la organización.',
            'telefono.max' => 'El teléfono no debe superar :max caracteres.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'nombre' => 'nombre',
            'email' => 'correo electrónico',
            'telefono' => 'teléfono',
            'es_activa' => 'estado',
        ];
    }

    public function setOrganizacion(Organizacion $organizacion): void
    {
        $this->id = $organizacion->id;
        $this->nombre = $organizacion->nombre;
        $this->email = $organizacion->email;
        $this->telefono = $organizacion->telefono;
        $this->es_activa = (bool) $organizacion->es_activa;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->nombre = '';
        $this->email = null;
        $this->telefono = null;
        $this->es_activa = true;
    }
}
