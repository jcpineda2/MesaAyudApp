<?php

namespace App\Livewire\Forms;

use App\Models\Usuario;
use Illuminate\Validation\Rule;
use Livewire\Form;

class UsuarioForm extends Form
{
    public ?int $id = null;

    public ?int $persona_id = null;

    public string $nombre_usuario = '';

    public string $email = '';

    public ?string $password = null;

    public ?string $password_confirmation = null;

    public bool $es_activo = true;

    public function rules(): array
    {
        return [
            'persona_id' => [
                'required',
                'integer',
                'exists:personas,id',
                Rule::unique('usuarios', 'persona_id')->ignore($this->id),
            ],
            'nombre_usuario' => [
                'required',
                'string',
                'max:255',
                Rule::unique('usuarios', 'nombre_usuario')->ignore($this->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($this->id),
            ],
            'password' => [
                $this->id ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'es_activo' => [
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'persona_id' => 'persona',
            'nombre_usuario' => 'nombre de usuario',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'password_confirmation' => 'confirmación de contraseña',
            'es_activo' => 'estado',
        ];
    }

    public function setUsuario(Usuario $usuario): void
    {
        $this->id = $usuario->id;
        $this->persona_id = $usuario->persona_id;
        $this->nombre_usuario = $usuario->nombre_usuario;
        $this->email = $usuario->email;
        $this->password = null;
        $this->password_confirmation = null;
        $this->es_activo = (bool) $usuario->es_activo;
    }

    public function resetear(): void
    {
        $this->reset();

        $this->id = null;
        $this->persona_id = null;
        $this->nombre_usuario = '';
        $this->email = '';
        $this->password = null;
        $this->password_confirmation = null;
        $this->es_activo = true;
    }
}
