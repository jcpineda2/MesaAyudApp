<?php

namespace App\Livewire\Forms;

use App\Models\TicketEstado;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TicketEstadoForm extends Form
{
    public ?int $id = null;

    public string $codigo = '';

    public string $nombre = '';

    public ?string $descripcion = null;

    public bool $es_estado_final = false;

    public int $orden = 1;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ticket_estados', 'codigo')->ignore($this->id),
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
            'es_estado_final' => [
                'boolean',
            ],
            'orden' => [
                'required',
                'integer',
                'min:1',
                'max:255',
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
            'codigo.required' => 'Debe ingresar el código del estado.',
            'codigo.unique' => 'Ya existe un estado con ese código.',
            'nombre.required' => 'Debe ingresar el nombre del estado.',
            'orden.required' => 'Debe ingresar el orden del estado.',
            'orden.min' => 'El orden debe ser como mínimo :min.',
            'orden.max' => 'El orden no debe ser mayor a :max.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'codigo' => 'código',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'es_estado_final' => 'estado final',
            'orden' => 'orden',
            'es_activo' => 'estado',
        ];
    }

    public function setTicketEstado(TicketEstado $ticketEstado): void
    {
        $this->id = $ticketEstado->id;
        $this->codigo = $ticketEstado->codigo;
        $this->nombre = $ticketEstado->nombre;
        $this->descripcion = $ticketEstado->descripcion;
        $this->es_estado_final = (bool) $ticketEstado->es_estado_final;
        $this->orden = (int) $ticketEstado->orden;
        $this->es_activo = (bool) $ticketEstado->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->codigo = '';
        $this->nombre = '';
        $this->descripcion = null;
        $this->es_estado_final = false;
        $this->orden = 1;
        $this->es_activo = true;
    }
}
