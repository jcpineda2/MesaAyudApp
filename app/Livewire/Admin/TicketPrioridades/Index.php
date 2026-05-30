<?php

namespace App\Livewire\Admin\TicketPrioridades;

use App\Livewire\Forms\TicketPrioridadForm;
use App\Models\TicketPrioridad;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketPrioridadForm $form;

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
            $ticketPrioridad = TicketPrioridad::query()->findOrFail($this->form->id);

            $ticketPrioridad->update($datos);

            session()->flash('mensaje', 'Prioridad actualizada correctamente.');
        } else {
            TicketPrioridad::query()->create($datos);

            session()->flash('mensaje', 'Prioridad creada correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketPrioridad = TicketPrioridad::query()->findOrFail($id);

        $this->form->setTicketPrioridad($ticketPrioridad);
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
        $ticketPrioridad = TicketPrioridad::query()->findOrFail($id);

        $ticketPrioridad->delete();

        session()->flash('mensaje', 'Prioridad eliminada correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $ticketPrioridades = TicketPrioridad::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('color', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('nivel')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.admin.ticket-prioridades.index', [
            'ticketPrioridades' => $ticketPrioridades,
        ]);
    }
}
