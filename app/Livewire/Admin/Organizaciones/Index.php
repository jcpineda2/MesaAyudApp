<?php

namespace App\Livewire\Admin\Organizaciones;

use App\Livewire\Forms\OrganizacionForm;
use App\Models\Organizacion;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public OrganizacionForm $form;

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
            $organizacion = Organizacion::query()->findOrFail($this->form->id);

            $organizacion->update($datos);

            session()->flash('mensaje', 'Organización actualizada correctamente.');
        } else {
            Organizacion::query()->create($datos);

            session()->flash('mensaje', 'Organización creada correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $organizacion = Organizacion::query()->findOrFail($id);

        $this->form->setOrganizacion($organizacion);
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
        $organizacion = Organizacion::query()->findOrFail($id);

        $organizacion->delete();

        session()->flash('mensaje', 'Organización eliminada correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $organizaciones = Organizacion::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('razon_social', 'like', '%' . $this->buscar . '%')
                        ->orWhere('ruc', 'like', '%' . $this->buscar . '%')
                        ->orWhere('email', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.organizaciones.index', [
            'organizaciones' => $organizaciones,
        ]);
    }
}
