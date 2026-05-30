<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $nombre_usuario = '';

    public string $password = '';

    public bool $remember = false;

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
        ];

        if (! Auth::attempt($credenciales, $this->remember)) {
            $this->addError('nombre_usuario', 'Las credenciales ingresadas no son correctas.');

            return;
        }

        request()->session()->regenerate();

        $this->redirectRoute('admin.tickets.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.guest');
    }
}
