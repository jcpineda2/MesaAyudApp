<?php

namespace App\Livewire\Forms;

use App\Models\Sede;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SedeForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public string $nombre = '';

    public ?string $direccion = null;

    public ?string $telefono = null;

    public ?string $email = null;

    public bool $es_principal = false;

    public bool $es_activa = true;

    public function rules(): array
    {
        return [
            'organizacion_id' => [
                'required',
                'integer',
                'exists:organizaciones,id',
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('sedes', 'nombre')
                    ->where(fn ($query) => $query->where('organizacion_id', $this->organizacion_id))
                    ->ignore($this->id),
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:50',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'es_principal' => [
                'boolean',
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
            'organizacion_id.required' => 'Debe seleccionar una organización.',
            'nombre.required' => 'Debe ingresar el nombre de la sede.',
            'nombre.unique' => 'Ya existe una sede con ese nombre en la organización seleccionada.',
            'email.email' => 'Debe ingresar un correo electrónico válido para la sede.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'nombre' => 'nombre',
            'direccion' => 'dirección',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
            'es_principal' => 'sede principal',
            'es_activa' => 'estado',
        ];
    }

    public function setSede(Sede $sede): void
    {
        $this->id = $sede->id;
        $this->organizacion_id = $sede->organizacion_id;
        $this->nombre = $sede->nombre;
        $this->direccion = $sede->direccion;
        $this->telefono = $sede->telefono;
        $this->email = $sede->email;
        $this->es_principal = (bool) $sede->es_principal;
        $this->es_activa = (bool) $sede->es_activa;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->nombre = '';
        $this->direccion = null;
        $this->telefono = null;
        $this->email = null;
        $this->es_principal = false;
        $this->es_activa = true;
    }
}
