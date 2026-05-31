<?php

namespace App\Livewire\Forms;

use App\Models\TicketAsignacion;
use Livewire\Form;

class TicketAsignacionForm extends Form
{
    public ?int $id = null;

    public ?int $equipo_soporte_id = null;

    public ?int $tecnico_usuario_id = null;

    public ?string $motivo_liberacion = null;

    public bool $es_asignacion_actual = true;

    public function rules(): array
    {
        return [
            'equipo_soporte_id' => [
                'required',
                'integer',
                'exists:equipos_soporte,id',
            ],
            'tecnico_usuario_id' => [
                'nullable',
                'integer',
                'exists:usuarios,id',
            ],
            'motivo_liberacion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'es_asignacion_actual' => [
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
            'equipo_soporte_id.required' => 'Debe seleccionar el equipo de soporte responsable.',
            'equipo_soporte_id.exists' => 'El equipo de soporte seleccionado no existe o no está disponible.',
            'tecnico_usuario_id.exists' => 'El técnico seleccionado no existe o no está disponible.',
            'motivo_liberacion.max' => 'El motivo de liberación no debe superar :max caracteres.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'equipo_soporte_id' => 'equipo de soporte',
            'tecnico_usuario_id' => 'técnico asignado',
            'motivo_liberacion' => 'motivo de liberación',
            'es_asignacion_actual' => 'asignación actual',
        ];
    }

    public function setTicketAsignacion(TicketAsignacion $ticketAsignacion): void
    {
        $this->id = $ticketAsignacion->id;
        $this->equipo_soporte_id = $ticketAsignacion->equipo_soporte_id;
        $this->tecnico_usuario_id = $ticketAsignacion->tecnico_usuario_id;
        $this->motivo_liberacion = $ticketAsignacion->motivo_liberacion;
        $this->es_asignacion_actual = (bool) $ticketAsignacion->es_asignacion_actual;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->equipo_soporte_id = null;
        $this->tecnico_usuario_id = null;
        $this->motivo_liberacion = null;
        $this->es_asignacion_actual = true;
    }
}
