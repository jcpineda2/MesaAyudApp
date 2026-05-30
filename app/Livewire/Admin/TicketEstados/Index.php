<?php

namespace App\Livewire\Admin\TicketEstados;

use App\Livewire\Forms\TicketEstadoForm;
use App\Models\TicketEstado;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketEstadoForm $form;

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
            $ticketEstado = TicketEstado::query()->findOrFail($this->form->id);

            $ticketEstado->update($datos);

            session()->flash('mensaje', 'Estado de ticket actualizado correctamente.');
        } else {
            TicketEstado::query()->create($datos);

            session()->flash('mensaje', 'Estado de ticket creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketEstado = TicketEstado::query()->findOrFail($id);

        $this->form->setTicketEstado($ticketEstado);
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
        $ticketEstado = TicketEstado::query()->findOrFail($id);

        $ticketEstado->delete();

        session()->flash('mensaje', 'Estado de ticket eliminado correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $ticketEstados = TicketEstado::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('orden')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.admin.ticket-estados.index', [
            'ticketEstados' => $ticketEstados,
        ]);
    }
}
