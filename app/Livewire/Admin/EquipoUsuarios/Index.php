<?php

namespace App\Livewire\Admin\EquipoUsuarios;

use App\Livewire\Forms\EquipoUsuarioForm;
use App\Models\EquipoSoporte;
use App\Models\EquipoUsuario;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public EquipoUsuarioForm $form;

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

        if ($this->form->id) {
            $equipoUsuario = EquipoUsuario::query()->findOrFail($this->form->id);

            $equipoUsuario->update($datos);

            session()->flash('mensaje', 'Integrante actualizado correctamente.');
        } else {
            EquipoUsuario::query()->create($datos);

            session()->flash('mensaje', 'Integrante agregado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $equipoUsuario = EquipoUsuario::query()->findOrFail($id);

        $this->form->setEquipoUsuario($equipoUsuario);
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
            $equipoUsuario = EquipoUsuario::query()->findOrFail($id);

            $equipoUsuario->delete();

            session()->flash('mensaje', 'Integrante eliminado del equipo correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este integrante porque tiene registros relacionados.'
            );
        }
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $equiposSoporte = EquipoSoporte::query()
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $usuarios = Usuario::query()
            ->with('persona')
            ->orderBy('nombre_usuario')
            ->get();

        $equipoUsuarios = EquipoUsuario::query()
            ->with([
                'equipoSoporte',
                'equipoSoporte.organizacion',
                'usuario',
                'usuario.persona',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->orWhereHas('equipoSoporte', function ($equipoQuery) {
                            $equipoQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('equipoSoporte.organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('usuario', function ($usuarioQuery) {
                            $usuarioQuery
                                ->where('nombre_usuario', 'like', '%' . $this->buscar . '%')
                                ->orWhere('email', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('usuario.persona', function ($personaQuery) {
                            $personaQuery
                                ->where('numero_documento', 'like', '%' . $this->buscar . '%')
                                ->orWhere('nombres', 'like', '%' . $this->buscar . '%')
                                ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.equipo-usuarios.index', [
            'equipoUsuarios' => $equipoUsuarios,
            'equiposSoporte' => $equiposSoporte,
            'usuarios' => $usuarios,
        ]);
    }
}
