<?php

namespace App\Livewire\Forms;

use App\Models\EquipoUsuario;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EquipoUsuarioForm extends Form
{
    public ?int $id = null;

    public ?int $equipo_soporte_id = null;

    public ?int $usuario_id = null;

    public bool $es_lider = false;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'equipo_soporte_id' => [
                'required',
                'integer',
                'exists:equipos_soporte,id',
            ],
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
                Rule::unique('equipo_usuario', 'usuario_id')
                    ->where(fn ($query) => $query->where('equipo_soporte_id', $this->equipo_soporte_id))
                    ->ignore($this->id),
            ],
            'es_lider' => [
                'boolean',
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
            'equipo_soporte_id.required' => 'Debe seleccionar un equipo de soporte.',
            'equipo_soporte_id.exists' => 'El equipo de soporte seleccionado no existe o no está disponible.',
            'usuario_id.required' => 'Debe seleccionar un usuario.',
            'usuario_id.exists' => 'El usuario seleccionado no existe o no está disponible.',
            'usuario_id.unique' => 'Este usuario ya pertenece al equipo de soporte seleccionado.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'equipo_soporte_id' => 'equipo de soporte',
            'usuario_id' => 'usuario',
            'es_lider' => 'líder del equipo',
            'es_activo' => 'estado',
        ];
    }

    public function setEquipoUsuario(EquipoUsuario $equipoUsuario): void
    {
        $this->id = $equipoUsuario->id;
        $this->equipo_soporte_id = $equipoUsuario->equipo_soporte_id;
        $this->usuario_id = $equipoUsuario->usuario_id;
        $this->es_lider = (bool) $equipoUsuario->es_lider;
        $this->es_activo = (bool) $equipoUsuario->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->equipo_soporte_id = null;
        $this->usuario_id = null;
        $this->es_lider = false;
        $this->es_activo = true;
    }
}
