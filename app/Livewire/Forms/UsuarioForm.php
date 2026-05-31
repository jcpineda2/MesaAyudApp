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
            'persona_id.required' => 'Debe seleccionar la persona vinculada al usuario.',
            'persona_id.exists' => 'La persona seleccionada no existe o no está disponible.',
            'persona_id.unique' => 'La persona seleccionada ya tiene un usuario asignado.',
            'nombre_usuario.required' => 'Debe ingresar el nombre de usuario.',
            'nombre_usuario.unique' => 'Ya existe un usuario con ese nombre de usuario.',
            'email.required' => 'Debe ingresar el correo electrónico del usuario.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Ya existe un usuario con ese correo electrónico.',
            'password.required' => 'Debe ingresar la contraseña.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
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
