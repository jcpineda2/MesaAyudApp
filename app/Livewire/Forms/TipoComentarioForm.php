<?php

namespace App\Livewire\Forms;

use App\Models\TipoComentario;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TipoComentarioForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tipos_comentario', 'codigo')->ignore($this->id),
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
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
            'codigo' => 'código',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_activo' => 'estado',
        ];
    }

    public function setTipoComentario(TipoComentario $tipoComentario): void
    {
        $this->id = $tipoComentario->id;
        $this->codigo = $tipoComentario->codigo;
        $this->nombre = $tipoComentario->nombre;
        $this->descripcion = $tipoComentario->descripcion;
        $this->es_activo = (bool) $tipoComentario->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_activo = true;
    }
}
