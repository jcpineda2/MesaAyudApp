<?php

namespace App\Livewire\Forms;

use App\Models\Cargo;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CargoForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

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
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('cargos', 'nombre')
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
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_activo' => 'estado',
        ];
    }

    public function setCargo(Cargo $cargo): void
    {
        $this->id = $cargo->id;
        $this->organizacion_id = $cargo->organizacion_id;
        $this->nombre = $cargo->nombre;
        $this->descripcion = $cargo->descripcion;
        $this->es_activo = (bool) $cargo->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_activo = true;
    }
}
