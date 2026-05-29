<?php

namespace App\Livewire\Admin\Cargos;

use App\Livewire\Forms\CargoForm;
use App\Models\Cargo;
use App\Models\Organizacion;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public CargoForm $form;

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
            $cargo = Cargo::query()->findOrFail($this->form->id);

            $cargo->update($datos);

            session()->flash('mensaje', 'Cargo actualizado correctamente.');
        } else {
            Cargo::query()->create($datos);

            session()->flash('mensaje', 'Cargo creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $cargo = Cargo::query()->findOrFail($id);

        $this->form->setCargo($cargo);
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
            $cargo = Cargo::query()->findOrFail($id);

            $cargo->delete();

            session()->flash('mensaje', 'Cargo eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este cargo porque tiene personas relacionadas.'
            );
        }
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $organizaciones = Organizacion::query()
            ->where('es_activa', true)
            ->orderBy('nombre')
            ->get();

        $cargos = Cargo::query()
            ->with('organizacion')
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.cargos.index', [
            'cargos' => $cargos,
            'organizaciones' => $organizaciones,
        ]);
    }
}
