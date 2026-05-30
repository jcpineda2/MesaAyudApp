<?php

namespace App\Livewire\Admin\TiposComentario;

use App\Livewire\Forms\TipoComentarioForm;
use App\Models\TipoComentario;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TipoComentarioForm $form;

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
            $tipoComentario = TipoComentario::query()->findOrFail($this->form->id);

            $tipoComentario->update($datos);

            session()->flash('mensaje', 'Tipo de comentario actualizado correctamente.');
        } else {
            TipoComentario::query()->create($datos);

            session()->flash('mensaje', 'Tipo de comentario creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $tipoComentario = TipoComentario::query()->findOrFail($id);

        $this->form->setTipoComentario($tipoComentario);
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
        $tipoComentario = TipoComentario::query()->findOrFail($id);

        $tipoComentario->delete();

        session()->flash('mensaje', 'Tipo de comentario eliminado correctamente.');
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $tiposComentario = TipoComentario::query()
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $this->buscar . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.tipos-comentario.index', [
            'tiposComentario' => $tiposComentario,
        ]);
    }
}
