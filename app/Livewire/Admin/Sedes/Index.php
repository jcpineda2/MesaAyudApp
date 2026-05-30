<?php

namespace App\Livewire\Admin\Sedes;

use App\Livewire\Forms\SedeForm;
use App\Models\Organizacion;
use App\Models\Sede;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public SedeForm $form;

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
            $sede = Sede::query()->findOrFail($this->form->id);

            $sede->update($datos);

            session()->flash('mensaje', 'Sede actualizada correctamente.');
        } else {
            $sede = Sede::query()->create($datos);

            session()->flash('mensaje', 'Sede creada correctamente.');
        }

        if ($sede->es_principal) {
            Sede::query()
                ->where('organizacion_id', $sede->organizacion_id)
                ->where('id', '!=', $sede->id)
                ->update([
                    'es_principal' => false,
                ]);
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $sede = Sede::query()->findOrFail($id);

        $this->form->setSede($sede);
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
        $sede = Sede::query()->findOrFail($id);

        $sede->delete();

        session()->flash('mensaje', 'Sede eliminada correctamente.');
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
            ->with('organizacion')
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('direccion', 'like', '%' . $this->buscar . '%')
                        ->orWhere('email', 'like', '%' . $this->buscar . '%')
                        ->orWhere('telefono', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);


        return view('livewire.admin.sedes.index', [
            'sedes' => $sedes,
            'organizaciones' => $organizaciones,
        ]);
    }
}
