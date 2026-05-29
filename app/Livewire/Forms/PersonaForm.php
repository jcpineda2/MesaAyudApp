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
