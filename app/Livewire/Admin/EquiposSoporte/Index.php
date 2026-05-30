<?php

namespace App\Livewire\Admin\EquiposSoporte;

use App\Livewire\Forms\EquipoSoporteForm;
use App\Models\Departamento;
use App\Models\EquipoSoporte;
use App\Models\Organizacion;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public EquipoSoporteForm $form;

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
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if ($this->form->id) {
            $equipoSoporte = EquipoSoporte::query()->findOrFail($this->form->id);

            $equipoSoporte->update($datos);

            session()->flash('mensaje', 'Equipo de soporte actualizado correctamente.');
        } else {
            EquipoSoporte::query()->create($datos);

            session()->flash('mensaje', 'Equipo de soporte creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $equipoSoporte = EquipoSoporte::query()->findOrFail($id);

        $this->form->setEquipoSoporte($equipoSoporte);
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
            $equipoSoporte = EquipoSoporte::query()->findOrFail($id);

            $equipoSoporte->delete();

            session()->flash('mensaje', 'Equipo de soporte eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este equipo porque tiene registros relacionados.'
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

        $equiposSoporte = EquipoSoporte::query()
            ->with([
                'organizacion',
                'departamento',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('departamento', function ($departamentoQuery) {
                            $departamentoQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.equipos-soporte.index', [
            'equiposSoporte' => $equiposSoporte,
            'organizaciones' => $organizaciones,
            'departamentos' => $departamentos,
        ]);
    }
}
