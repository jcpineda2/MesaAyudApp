<?php

namespace App\Livewire\Forms;

use App\Models\Usuario;
use Livewire\Form;

class UsuarioRolForm extends Form
{
    public ?int $usuario_id = null;

    public array $roles = [];

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'roles' => [
                'required',
                'array',
                'min:1',
            ],
            'roles.*' => [
                'integer',
                'exists:roles,id',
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
            'usuario_id.required' => 'Debe seleccionar un usuario.',
            'usuario_id.exists' => 'El usuario seleccionado no existe o no está disponible.',
            'roles.required' => 'Debe seleccionar al menos un rol.',
            'roles.array' => 'Los roles seleccionados no tienen un formato válido.',
            'roles.min' => 'Debe seleccionar al menos un rol.',
            'roles.*.integer' => 'Uno de los roles seleccionados no es válido.',
            'roles.*.exists' => 'Uno de los roles seleccionados no existe o no está disponible.',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'usuario_id' => 'usuario',
            'roles' => 'roles',
            'roles.*' => 'rol',
        ];
    }

    public function setUsuario(Usuario $usuario): void
    {
        $this->usuario_id = $usuario->id;

        $this->roles = $usuario->roles()
            ->pluck('roles.id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
    }

    public function resetear(): void
    {
        $this->reset();

        $this->usuario_id = null;
        $this->roles = [];
    }
}
