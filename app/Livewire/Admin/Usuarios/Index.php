<?php

namespace App\Livewire\Admin\Usuarios;

use App\Livewire\Forms\UsuarioForm;
use App\Models\Persona;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public UsuarioForm $form;

    public bool $mostrarFormulario = false;

    public string $buscar = '';

    protected string $paginationTheme = 'tailwind';

    public function crear(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $this->mostrarFormulario = true;
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if (blank($datos['password'] ?? null)) {
            unset($datos['password']);
        }

        unset($datos['password_confirmation']);

        $datos['email'] = strtolower($datos['email']);

        if ($this->form->id) {
            $usuario = Usuario::query()->findOrFail($this->form->id);

            $usuario->update($datos);

            session()->flash('mensaje', 'Usuario actualizado correctamente.');
        } else {
            Usuario::query()->create($datos);

            session()->flash('mensaje', 'Usuario creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $usuario = Usuario::query()->findOrFail($id);

        $this->form->setUsuario($usuario);
        $this->resetErrorBag();

        $this->mostrarFormulario = true;
    }

    public function cancelar(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $this->mostrarFormulario = false;
    }

    public function eliminar(int $id): void
    {
        try {
            $usuario = Usuario::query()->findOrFail($id);

            $usuario->delete();

            session()->flash('mensaje', 'Usuario eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este usuario porque tiene registros relacionados.'
            );
        }
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $personas = Persona::query()
            ->with('organizacion')
            ->where('es_activo', true)
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get();

        $usuarios = Usuario::query()
            ->with([
                'persona',
                'persona.organizacion',
                'persona.departamento',
                'persona.cargo',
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
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.usuarios.index', [
            'usuarios' => $usuarios,
            'personas' => $personas,
        ]);
    }
}
