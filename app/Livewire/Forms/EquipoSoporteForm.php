<?php

namespace App\Livewire\Forms;

use App\Models\EquipoSoporte;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EquipoSoporteForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public ?int $departamento_id = null;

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
            'departamento_id' => [
                'nullable',
                'integer',
                'exists:departamentos,id',
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('equipos_soporte', 'nombre')
                    ->where(fn ($query) => $query->where('organizacion_id', $this->organizacion_id))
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
            'departamento_id.exists' => 'El departamento seleccionado no existe o no está disponible.',
            'nombre.required' => 'Debe ingresar el nombre del equipo de soporte.',
            'nombre.unique' => 'Ya existe un equipo de soporte con ese nombre en la organización seleccionada.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'departamento_id' => 'departamento',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_activo' => 'estado',
        ];
    }

    public function setEquipoSoporte(EquipoSoporte $equipoSoporte): void
    {
        $this->id = $equipoSoporte->id;
        $this->organizacion_id = $equipoSoporte->organizacion_id;
        $this->departamento_id = $equipoSoporte->departamento_id;
        $this->nombre = $equipoSoporte->nombre;
        $this->descripcion = $equipoSoporte->descripcion;
        $this->es_activo = (bool) $equipoSoporte->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->departamento_id = null;
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_activo = true;
    }
}
