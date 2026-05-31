<?php

namespace App\Livewire\Forms;

use App\Models\Persona;
use Illuminate\Validation\Rule;
use Livewire\Form;

class PersonaForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public string $numero_documento = '';

    public string $nombres = '';

    public string $apellidos = '';

    public ?string $email = null;

    public ?string $telefono = null;

    public ?int $departamento_id = null;

    public ?int $cargo_id = null;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'organizacion_id' => [
                'required',
                'integer',
                'exists:organizaciones,id',
            ],
            'numero_documento' => [
                'required',
                'string',
                'max:30',
                Rule::unique('personas', 'numero_documento')->ignore($this->id),
            ],
            'nombres' => [
                'required',
                'string',
                'max:150',
            ],
            'apellidos' => [
                'required',
                'string',
                'max:150',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('personas', 'email')->ignore($this->id),
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:50',
            ],
            'departamento_id' => [
                'nullable',
                'integer',
                'exists:departamentos,id',
            ],
            'cargo_id' => [
                'nullable',
                'integer',
                'exists:cargos,id',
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
            'organizacion_id.required' => 'Debe seleccionar una organización.',
            'numero_documento.required' => 'Debe ingresar el número de documento.',
            'numero_documento.unique' => 'Ya existe una persona registrada con ese número de documento.',
            'nombres.required' => 'Debe ingresar los nombres de la persona.',
            'apellidos.required' => 'Debe ingresar los apellidos de la persona.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Ya existe una persona registrada con ese correo electrónico.',
            'departamento_id.exists' => 'El departamento seleccionado no existe o no está disponible.',
            'cargo_id.exists' => 'El cargo seleccionado no existe o no está disponible.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'numero_documento' => 'número de documento',
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'email' => 'correo electrónico',
            'telefono' => 'teléfono',
            'departamento_id' => 'departamento',
            'cargo_id' => 'cargo',
            'es_activo' => 'estado',
        ];
    }

    public function setPersona(Persona $persona): void
    {
        $this->id = $persona->id;
        $this->organizacion_id = $persona->organizacion_id;
        $this->numero_documento = $persona->numero_documento;
        $this->nombres = $persona->nombres;
        $this->apellidos = $persona->apellidos;
        $this->email = $persona->email;
        $this->telefono = $persona->telefono;
        $this->departamento_id = $persona->departamento_id;
        $this->cargo_id = $persona->cargo_id;
        $this->es_activo = (bool) $persona->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->numero_documento = '';
        $this->nombres = '';
        $this->apellidos = '';
        $this->email = null;
        $this->telefono = null;
        $this->departamento_id = null;
        $this->cargo_id = null;
        $this->es_activo = true;
    }
}
