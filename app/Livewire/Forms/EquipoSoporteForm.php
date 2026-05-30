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
