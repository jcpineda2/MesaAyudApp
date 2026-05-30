<?php

namespace App\Livewire\Admin\TicketImpactos;

use App\Livewire\Forms\TicketImpactoForm;
use App\Models\TicketImpacto;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketImpactoForm $form;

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
            $ticketImpacto = TicketImpacto::query()->findOrFail($this->form->id);

            $ticketImpacto->update($datos);

            session()->flash('mensaje', 'Impacto actualizado correctamente.');
        } else {
            TicketImpacto::query()->create($datos);

            session()->flash('mensaje', 'Impacto creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketImpacto = TicketImpacto::query()->findOrFail($id);

        $this->form->setTicketImpacto($ticketImpacto);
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
        $ticketImpacto = TicketImpacto::query()->findOrFail($id);

        $ticketImpacto->delete();

        session()->flash('mensaje', 'Impacto eliminado correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $ticketImpactos = TicketImpacto::query()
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

        return view('livewire.admin.ticket-impactos.index', [
            'ticketImpactos' => $ticketImpactos,
        ]);
    }
}
