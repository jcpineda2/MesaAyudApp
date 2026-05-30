<?php

namespace App\Livewire\Admin\TicketCategorias;

use App\Livewire\Forms\TicketCategoriaForm;
use App\Models\Organizacion;
use App\Models\TicketCategoria;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public TicketCategoriaForm $form;

    public bool $mostrarFormulario = false;

    public string $buscar = '';

    protected string $paginationTheme = 'tailwind';

    public function crear(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $this->mostrarFormulario = true;
    }

    public function updatedFormOrganizacionId(): void
    {
        $this->form->categoria_padre_id = null;
        $this->form->nivel = 1;
    }

    public function updatedFormCategoriaPadreId(): void
    {
        if (! $this->form->categoria_padre_id) {
            $this->form->nivel = 1;

            return;
        }

        $categoriaPadre = TicketCategoria::query()
            ->find($this->form->categoria_padre_id);

        if ($categoriaPadre) {
            $this->form->nivel = ((int) $categoriaPadre->nivel) + 1;
        }
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if ($this->form->id) {
            $ticketCategoria = TicketCategoria::query()->findOrFail($this->form->id);

            $ticketCategoria->update($datos);

            session()->flash('mensaje', 'Categoría actualizada correctamente.');
        } else {
            TicketCategoria::query()->create($datos);

            session()->flash('mensaje', 'Categoría creada correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticketCategoria = TicketCategoria::query()->findOrFail($id);

        $this->form->setTicketCategoria($ticketCategoria);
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
            $ticketCategoria = TicketCategoria::query()->findOrFail($id);

            $ticketCategoria->delete();

            session()->flash('mensaje', 'Categoría eliminada correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar esta categoría porque tiene subcategorías o tickets relacionados.'
            );
        }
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

        $categoriasPadre = TicketCategoria::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->when($this->form->id, function ($query) {
                $query->where('id', '!=', $this->form->id);
            })
            ->where('es_activa', true)
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->get();

        $ticketCategorias = TicketCategoria::query()
            ->with([
                'organizacion',
                'categoriaPadre',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('nombre', 'like', '%' . $this->buscar . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('organizacion', function ($organizacionQuery) {
                            $organizacionQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('categoriaPadre', function ($padreQuery) {
                            $padreQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->orderBy('organizacion_id')
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.admin.ticket-categorias.index', [
            'ticketCategorias' => $ticketCategorias,
            'organizaciones' => $organizaciones,
            'categoriasPadre' => $categoriasPadre,
        ]);
    }
}
