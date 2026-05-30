<?php

namespace App\Livewire\Admin\TicketUrgencias;

use App\Livewire\Forms\TicketUrgenciaForm;
use App\Models\TicketUrgencia;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketUrgenciaForm $form;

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
            $ticketUrgencia = TicketUrgencia::query()->findOrFail($this->form->id);

            $ticketUrgencia->update($datos);

            session()->flash('mensaje', 'Urgencia actualizada correctamente.');
        } else {
            TicketUrgencia::query()->create($datos);

            session()->flash('mensaje', 'Urgencia creada correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketUrgencia = TicketUrgencia::query()->findOrFail($id);

        $this->form->setTicketUrgencia($ticketUrgencia);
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
        $ticketUrgencia = TicketUrgencia::query()->findOrFail($id);

        $ticketUrgencia->delete();

        session()->flash('mensaje', 'Urgencia eliminada correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $ticketUrgencias = TicketUrgencia::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('nivel')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.admin.ticket-urgencias.index', [
            'ticketUrgencias' => $ticketUrgencias,
        ]);
    }
}
