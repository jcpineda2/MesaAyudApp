<?php

namespace App\Livewire\Admin\TiposEventoTicket;

use App\Livewire\Forms\TipoEventoTicketForm;
use App\Models\TipoEventoTicket;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TipoEventoTicketForm $form;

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
            $tipoEventoTicket = TipoEventoTicket::query()->findOrFail($this->form->id);

            $tipoEventoTicket->update($datos);

            session()->flash('mensaje', 'Tipo de evento actualizado correctamente.');
        } else {
            TipoEventoTicket::query()->create($datos);

            session()->flash('mensaje', 'Tipo de evento creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $tipoEventoTicket = TipoEventoTicket::query()->findOrFail($id);

        $this->form->setTipoEventoTicket($tipoEventoTicket);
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
        $tipoEventoTicket = TipoEventoTicket::query()->findOrFail($id);

        $tipoEventoTicket->delete();

        session()->flash('mensaje', 'Tipo de evento eliminado correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $tiposEventoTicket = TipoEventoTicket::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.tipos-evento-ticket.index', [
            'tiposEventoTicket' => $tiposEventoTicket,
        ]);
    }
}
