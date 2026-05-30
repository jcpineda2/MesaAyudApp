<?php

namespace App\Livewire\Admin\Departamentos;

use App\Livewire\Forms\DepartamentoForm;
use App\Models\Departamento;
use App\Models\Organizacion;
use App\Models\Sede;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public DepartamentoForm $form;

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
        $this->form->sede_id = null;
        $this->form->departamento_padre_id = null;
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if ($this->form->id) {
            $departamento = Departamento::query()->findOrFail($this->form->id);

            $departamento->update($datos);

            session()->flash('mensaje', 'Departamento actualizado correctamente.');
        } else {
            Departamento::query()->create($datos);

            session()->flash('mensaje', 'Departamento creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $departamento = Departamento::query()->findOrFail($id);

        $this->form->setDepartamento($departamento);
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
            $departamento = Departamento::query()->findOrFail($id);

            $departamento->delete();

            session()->flash('mensaje', 'Departamento eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este departamento porque tiene registros relacionados.'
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

        $sedes = Sede::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activa', true)
            ->orderBy('nombre')
            ->get();

        $departamentosPadre = Departamento::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->when($this->form->id, function ($query) {
                $query->where('id', '!=', $this->form->id);
            })
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $departamentos = Departamento::query()
            ->with([
                'organizacion',
                'sede',
                'departamentoPadre',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('sede', function ($sedeQuery) {
                            $sedeQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('departamentoPadre', function ($padreQuery) {
                            $padreQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.departamentos.index', [
            'departamentos' => $departamentos,
            'organizaciones' => $organizaciones,
            'sedes' => $sedes,
            'departamentosPadre' => $departamentosPadre,
        ]);
    }
}
