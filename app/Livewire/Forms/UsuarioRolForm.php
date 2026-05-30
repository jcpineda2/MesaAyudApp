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
