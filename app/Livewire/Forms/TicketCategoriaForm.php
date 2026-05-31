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
                    ->where(
                        fn($query) => $query
                            ->where('organizacion_id', $this->organizacion_id)
                            ->where('categoria_padre_id', $this->categoria_padre_id)
                    )
                    ->ignore($this->id),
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
            'categoria_padre_id.exists' => 'La categoría superior seleccionada no existe o no está disponible.',
            'categoria_padre_id.not_in' => 'Una categoría no puede ser superior de sí misma.',
            'nombre.required' => 'Debe ingresar el nombre de la categoría.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre en la organización y categoría superior seleccionadas.',
            'nivel.required' => 'Debe ingresar el nivel de la categoría.',
            'nivel.min' => 'El nivel de la categoría debe ser como mínimo :min.',
            'nivel.max' => 'El nivel de la categoría no debe ser mayor a :max.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'organizacion_id' => 'organización',
            'categoria_padre_id' => 'categoría superior',
            'nombre' => 'nombre',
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
        $this->nivel = 1;
        $this->es_activa = true;
    }
}
