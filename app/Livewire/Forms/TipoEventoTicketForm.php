<?php

namespace App\Livewire\Forms;

use App\Models\TipoEventoTicket;
use Illuminate\Validation\Rule;
use Livewire\Form;

class TipoEventoTicketForm extends Form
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
                'max:70',
                Rule::unique('tipos_evento_ticket', 'codigo')->ignore($this->id),
            ],
            'nombre' => [
                'required',
                'string',
                'max:150',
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
            'codigo.required' => 'Debe ingresar el código del tipo de evento.',
            'codigo.unique' => 'Ya existe un tipo de evento con ese código.',
            'nombre.required' => 'Debe ingresar el nombre del tipo de evento.',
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

    public function setTipoEventoTicket(TipoEventoTicket $tipoEventoTicket): void
    {
        $this->id = $tipoEventoTicket->id;
        $this->codigo = $tipoEventoTicket->codigo;
        $this->nombre = $tipoEventoTicket->nombre;
        $this->descripcion = $tipoEventoTicket->descripcion;
        $this->es_activo = (bool) $tipoEventoTicket->es_activo;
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
