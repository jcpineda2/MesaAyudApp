<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    public string $nombre_usuario = '';

    public string $password = '';

    public function ingresar(): void
    {
        $this->validate([
            'nombre_usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [], [
            'nombre_usuario' => 'nombre de usuario',
            'password' => 'contraseña',
        ]);

        $credenciales = [
            'nombre_usuario' => $this->nombre_usuario,
            'password' => $this->password,
            'es_activo' => true,
        ];

        if (! Auth::attempt($credenciales, false)) {
            $this->addError('nombre_usuario', 'Las credenciales ingresadas no son correctas o el usuario está inactivo.');

            return;
        }

        request()->session()->regenerate();

        $usuario = Auth::user();

        if ($usuario) {
            $usuario->forceFill([
                'ultimo_acceso' => now(),
            ])->save();
        }

        $this->redirectRoute('admin.tickets.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
