<?php

namespace App\Livewire\Admin\UsuarioRoles;

use App\Livewire\Forms\UsuarioRolForm;
use App\Models\Rol;
use App\Models\Usuario;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public UsuarioRolForm $form;

    public bool $mostrarFormulario = false;

    public string $buscar = '';

    protected string $paginationTheme = 'tailwind';

    public function asignar(int $usuarioId): void
    {
        $usuario = Usuario::query()
            ->with('roles')
            ->findOrFail($usuarioId);

        $this->form->setUsuario($usuario);
        $this->resetErrorBag();

        $this->mostrarFormulario = true;
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        $usuario = Usuario::query()->findOrFail($datos['usuario_id']);

        $usuario->roles()->sync($datos['roles']);

        session()->flash('mensaje', 'Roles asignados correctamente.');

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function quitarRoles(int $usuarioId): void
    {
        $usuario = Usuario::query()->findOrFail($usuarioId);

        $usuario->roles()->sync([]);

        session()->flash('mensaje', 'Roles quitados correctamente.');
    }

    public function cancelar(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $this->mostrarFormulario = false;
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $roles = Rol::query()
            ->where('es_activo', true)
            ->orderBy('nombre_rol')
            ->get();

        $usuarios = Usuario::query()
            ->with([
                'persona',
                'persona.organizacion',
                'roles',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre_usuario', 'like', '%' . $this->buscar . '%')
                        ->orWhere('email', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('persona', function ($personaQuery) {
                            $personaQuery
                                ->where('numero_documento', 'like', '%' . $this->buscar . '%')
                                ->orWhere('nombres', 'like', '%' . $this->buscar . '%')
                                ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('roles', function ($rolQuery) {
                            $rolQuery->where('nombre_rol', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.usuario-roles.index', [
            'usuarios' => $usuarios,
            'roles' => $roles,
        ]);
    }
}
