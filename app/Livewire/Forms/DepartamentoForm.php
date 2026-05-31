<?php

namespace App\Livewire\Forms;

use App\Models\Departamento;
use Illuminate\Validation\Rule;
use Livewire\Form;

class DepartamentoForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public ?int $sede_id = null;

    public ?int $departamento_padre_id = null;

    public string $nombre = '';

    public ?string $descripcion = null;

    public bool $es_activo = true;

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
            'departamento_padre_id' => [
                'nullable',
                'integer',
                'exists:departamentos,id',
                Rule::notIn([$this->id]),
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('departamentos', 'nombre')
                    ->where(fn ($query) => $query
                        ->where('organizacion_id', $this->organizacion_id)
                        ->where('sede_id', $this->sede_id)
                        ->where('departamento_padre_id', $this->departamento_padre_id)
                    )
                    ->ignore($this->id),
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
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
            'sede_id.exists' => 'La sede seleccionada no existe o no está disponible.',
            'departamento_padre_id.exists' => 'El departamento superior seleccionado no existe o no está disponible.',
            'departamento_padre_id.not_in' => 'Un departamento no puede ser superior de sí mismo.',
            'nombre.required' => 'Debe ingresar el nombre del departamento.',
            'nombre.unique' => 'Ya existe un departamento con ese nombre para la organización, sede y dependencia superior seleccionadas.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'sede_id' => 'sede',
            'departamento_padre_id' => 'departamento superior',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_activo' => 'estado',
        ];
    }

    public function setDepartamento(Departamento $departamento): void
    {
        $this->id = $departamento->id;
        $this->organizacion_id = $departamento->organizacion_id;
        $this->sede_id = $departamento->sede_id;
        $this->departamento_padre_id = $departamento->departamento_padre_id;
        $this->nombre = $departamento->nombre;
        $this->descripcion = $departamento->descripcion;
        $this->es_activo = (bool) $departamento->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->sede_id = null;
        $this->departamento_padre_id = null;
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_activo = true;
    }
}
