<?php

namespace App\Livewire\Forms;

use App\Models\TicketCategoria;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TicketCategoriaForm extends Form
{
    public ?int $id = null;

    public ?int $organizacion_id = null;

    public ?int $categoria_padre_id = null;

    public string $nombre = '';

    public ?string $descripcion = null;

    public int $nivel = 1;

    public bool $es_activa = true;

    public function rules(): array
    {
        return [
            'organizacion_id' => [
                'required',
                'integer',
                'exists:organizaciones,id',
            ],
            'categoria_padre_id' => [
                'nullable',
                'integer',
                'exists:ticket_categorias,id',
                Rule::notIn([$this->id]),
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('ticket_categorias', 'nombre')
                    ->where(fn ($query) => $query
                        ->where('organizacion_id', $this->organizacion_id)
                        ->where('categoria_padre_id', $this->categoria_padre_id)
                    )
                    ->ignore($this->id),
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'nivel' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],
            'es_activa' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'categoria_padre_id' => 'categoría superior',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'nivel' => 'nivel',
            'es_activa' => 'estado',
        ];
    }

    public function setTicketCategoria(TicketCategoria $ticketCategoria): void
    {
        $this->id = $ticketCategoria->id;
        $this->organizacion_id = $ticketCategoria->organizacion_id;
        $this->categoria_padre_id = $ticketCategoria->categoria_padre_id;
        $this->nombre = $ticketCategoria->nombre;
        $this->descripcion = $ticketCategoria->descripcion;
        $this->nivel = (int) $ticketCategoria->nivel;
        $this->es_activa = (bool) $ticketCategoria->es_activa;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->organizacion_id = null;
        $this->categoria_padre_id = null;
        $this->nombre = '';
        $this->descripcion = null;
        $this->nivel = 1;
        $this->es_activa = true;
    }
}
