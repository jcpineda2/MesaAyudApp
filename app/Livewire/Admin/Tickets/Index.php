<?php

namespace App\Livewire\Admin\Tickets;

use App\Livewire\Forms\TicketForm;
use App\Models\Departamento;
use App\Models\Organizacion;
use App\Models\Persona;
use App\Models\Sede;
use App\Models\Ticket;
use App\Models\TicketCategoria;
use App\Models\TicketEstado;
use App\Models\TicketImpacto;
use App\Models\TicketPrioridad;
use App\Models\TicketTipo;
use App\Models\TicketUrgencia;
use App\Models\TicketEstadoHistorial;
use App\Models\TicketEvento;
use App\Models\TipoEventoTicket;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]

class Index extends Component
{
    use WithPagination;

    public TicketForm $form;

    public bool $mostrarFormulario = false;

    public string $buscar = '';

    public ?int $filtroEstadoId = null;

    public ?int $filtroPrioridadId = null;

    public ?int $filtroOrganizacionId = null;

    public ?string $filtroFechaDesde = null;

    public ?string $filtroFechaHasta = null;

    protected string $paginationTheme = 'tailwind';

    public function crear(): void
    {
        $this->form->resetear();
        $this->resetErrorBag();

        $estadoAbierto = TicketEstado::query()
            ->where('codigo', 'ABIERTO')
            ->first();

        if ($estadoAbierto) {
            $this->form->estado_id = $estadoAbierto->id;
        }

        $this->mostrarFormulario = true;
    }

    public function updatedFormOrganizacionId(): void
    {
        $this->form->sede_id = null;
        $this->form->departamento_id = null;
        $this->form->solicitante_persona_id = null;
        $this->form->categoria_id = null;
    }

    public function guardar(): void
    {
        $datos = $this->form->validate();

        if ($this->form->id) {
            $ticket = Ticket::query()->findOrFail($this->form->id);

            $ticket->update($datos);

            session()->flash('mensaje', 'Ticket actualizado correctamente.');
        } else {
            $datos['codigo'] = $this->generarCodigoTicket();
            $datos['creado_por_usuario_id'] = Auth::id();
            $datos['fecha_apertura'] = now();
            $datos['es_reabierto'] = false;
            $datos['cantidad_reaperturas'] = 0;

            $ticket = Ticket::query()->create($datos);
            $this->registrarHistorialEstadoInicial($ticket);

            $this->registrarEvento(
                $ticket,
                'CREADO',
                'Ticket creado: ' . $ticket->codigo,
                [
                    'ticket_id' => $ticket->id,
                    'codigo' => $ticket->codigo,
                    'estado_id' => $ticket->estado_id,
                ]
            );


            session()->flash('mensaje', 'Ticket creado correctamente.');
        }

        $this->form->resetear();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $ticket = Ticket::query()->findOrFail($id);

        $this->form->setTicket($ticket);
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
            $ticket = Ticket::query()->findOrFail($id);

            $ticket->delete();

            session()->flash('mensaje', 'Ticket eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este ticket porque tiene registros relacionados.'
            );
        }
    }

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroEstadoId(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroPrioridadId(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroOrganizacionId(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroFechaDesde(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroFechaHasta(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset([
            'buscar',
            'filtroEstadoId',
            'filtroPrioridadId',
            'filtroOrganizacionId',
            'filtroFechaDesde',
            'filtroFechaHasta',
        ]);

        $this->resetPage();
    }

    private function generarCodigoTicket(): string
    {
        $ultimoId = (int) Ticket::query()->max('id') + 1;

        return 'TK-' . now()->format('Ymd') . '-' . str_pad((string) $ultimoId, 5, '0', STR_PAD_LEFT);
    }

    private function registrarHistorialEstadoInicial(Ticket $ticket): void
    {
        if (! $ticket->estado_id) {
            return;
        }

        TicketEstadoHistorial::query()->create([
            'ticket_id' => $ticket->id,
            'estado_anterior_id' => null,
            'estado_nuevo_id' => $ticket->estado_id,
            'cambiado_por_usuario_id' => Auth::id(),
            'comentario' => 'Ticket creado con estado inicial.',
        ]);
    }

    private function registrarEvento(
        Ticket $ticket,
        string $codigoTipoEvento,
        string $descripcion,
        ?array $datos = null
    ): void {
        $tipoEvento = TipoEventoTicket::query()
            ->where('codigo', $codigoTipoEvento)
            ->first();

        if (! $tipoEvento) {
            return;
        }

        $payload = [
            'ticket_id' => $ticket->id,
            'tipo_evento_id' => $tipoEvento->id,
            'usuario_id' => Auth::id(),
            'descripcion' => $descripcion,
            'fecha_evento' => now(),
        ];

        if (Schema::hasColumn('ticket_eventos', 'datos')) {
            $payload['datos'] = $datos;
        }

        TicketEvento::query()->create($payload);
    }

    public function render()
    {
        $organizaciones = Organizacion::query()
            ->where('es_activa', true)
            ->get();

        $sedes = Sede::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activa', true)
            ->get();

        $departamentos = Departamento::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activo', true)
            ->get();

        $personas = Persona::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activo', true)
            ->orderBy('apellidos')
            ->get();

        $categorias = TicketCategoria::query()
            ->when($this->form->organizacion_id, function ($query) {
                $query->where('organizacion_id', $this->form->organizacion_id);
            })
            ->where('es_activa', true)
            ->orderBy('nivel')
            ->get();

        $tipos = TicketTipo::query()
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $estados = TicketEstado::query()
            ->where('es_activo', true)
            ->orderBy('orden')
            ->get();

        $prioridades = TicketPrioridad::query()
            ->where('es_activo', true)
            ->orderBy('nivel')
            ->get();

        $impactos = TicketImpacto::query()
            ->where('es_activo', true)
            ->orderBy('nivel')
            ->get();

        $urgencias = TicketUrgencia::query()
            ->where('es_activo', true)
            ->orderBy('nivel')
            ->get();

        $tickets = Ticket::query()
            ->with([
                'organizacion',
                'sede',
                'departamento',
                'solicitante',
                'tipo',
                'categoria',
                'estado',
                'prioridad',
                'impacto',
                'urgencia',
                'creadoPor',
            ])
            ->when($this->buscar !== '', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('codigo', 'like', '%' . $this->buscar . '%')
                        ->orWhere('asunto', 'like', '%' . $this->buscar . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                        ->orWhereHas('solicitante', function ($personaQuery) {
                            $personaQuery
                                ->where('numero_documento', 'like', '%' . $this->buscar . '%')
                                ->orWhere('nombres', 'like', '%' . $this->buscar . '%')
                                ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('estado', function ($estadoQuery) {
                            $estadoQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        })
                        ->orWhereHas('prioridad', function ($prioridadQuery) {
                            $prioridadQuery->where('nombre', 'like', '%' . $this->buscar . '%');
                        });
                });
            })
            ->when($this->filtroEstadoId, function ($query) {
                $query->where('estado_id', $this->filtroEstadoId);
            })
            ->when($this->filtroPrioridadId, function ($query) {
                $query->where('prioridad_id', $this->filtroPrioridadId);
            })
            ->when($this->filtroOrganizacionId, function ($query) {
                $query->where('organizacion_id', $this->filtroOrganizacionId);
            })
            ->when($this->filtroFechaDesde, function ($query) {
                $query->whereDate('fecha_apertura', '>=', $this->filtroFechaDesde);
            })
            ->when($this->filtroFechaHasta, function ($query) {
                $query->whereDate('fecha_apertura', '<=', $this->filtroFechaHasta);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.tickets.index', [
            'tickets' => $tickets,
            'organizaciones' => $organizaciones,
            'sedes' => $sedes,
            'departamentos' => $departamentos,
            'personas' => $personas,
            'categorias' => $categorias,
            'tipos' => $tipos,
            'estados' => $estados,
            'prioridades' => $prioridades,
            'impactos' => $impactos,
            'urgencias' => $urgencias,
        ]);
    }
}
