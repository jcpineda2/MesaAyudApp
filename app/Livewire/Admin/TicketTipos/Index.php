<?php

namespace App\Livewire\Admin\TicketTipos;

use App\Livewire\Forms\TicketTipoForm;
use App\Models\TicketTipo;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketTipoForm $form;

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
            $ticketTipo = TicketTipo::query()->findOrFail($this->form->id);

            $ticketTipo->update($datos);

            session()->flash('mensaje', 'Tipo de ticket actualizado correctamente.');
        } else {
            TicketTipo::query()->create($datos);

            session()->flash('mensaje', 'Tipo de ticket creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketTipo = TicketTipo::query()->findOrFail($id);

        $this->form->setTicketTipo($ticketTipo);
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
        $ticketTipo = TicketTipo::query()->findOrFail($id);

        $ticketTipo->delete();

        session()->flash('mensaje', 'Tipo de ticket eliminado correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $ticketTipos = TicketTipo::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.ticket-tipos.index', [
            'ticketTipos' => $ticketTipos,
        ]);
    }
}
