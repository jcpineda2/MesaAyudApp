<?php

namespace App\Livewire\Admin\Personas;

use App\Livewire\Forms\PersonaForm;
use App\Models\Cargo;
use App\Models\Departamento;
use App\Models\Organizacion;
use App\Models\Persona;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public PersonaForm $form;

    public bool $mostrarFormulario = false;

    public string $buscar = '';

    protected string $paginationTheme = 'tailwind';

    public function crear(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $this->mostrarFormulario = true;
    }

    public function updatedFormOrganizacionId(): void
    {
        $this->form->departamento_id = null;
        $this->form->cargo_id = null;
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if ($this->form->id) {
            $persona = Persona::query()->findOrFail($this->form->id);

            $persona->update($datos);

            session()->flash('mensaje', 'Persona actualizada correctamente.');
        } else {
            Persona::query()->create($datos);

            session()->flash('mensaje', 'Persona creada correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $persona = Persona::query()->findOrFail($id);

        $this->form->setPersona($persona);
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
            $persona = Persona::query()->findOrFail($id);

            $persona->delete();

            session()->flash('mensaje', 'Persona eliminada correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar esta persona porque tiene registros relacionados.'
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
        $organizaciones = Organizacion::query()
            ->where('es_activa', true)
            ->orderBy('nombre')
            ->get();

        $departamentos = Departamento::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $cargos = Cargo::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $personas = Persona::query()
            ->with([
                'organizacion',
                'departamento',
                'cargo',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('numero_documento', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombres', 'like', '%' . $this->buscar . '%')
                        ->orWhere('apellidos', 'like', '%' . $this->buscar . '%')
                        ->orWhere('email', 'like', '%' . $this->buscar . '%')
                        ->orWhere('telefono', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('departamento', function ($departamentoQuery) {
                            $departamentoQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('cargo', function ($cargoQuery) {
                            $cargoQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.personas.index', [
            'personas' => $personas,
            'organizaciones' => $organizaciones,
            'departamentos' => $departamentos,
            'cargos' => $cargos,
        ]);
    }
}
