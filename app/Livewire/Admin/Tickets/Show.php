<?php

namespace App\Livewire\Admin\Tickets;

use App\Livewire\Forms\TicketArchivoForm;
use App\Livewire\Forms\TicketAsignacionForm;
use App\Livewire\Forms\TicketCambioEstadoForm;
use App\Livewire\Forms\TicketComentarioForm;
use App\Models\Archivo;
use App\Models\EquipoSoporte;
use App\Models\Ticket;
use App\Models\TicketArchivo;
use App\Models\TicketAsignacion;
use App\Models\TicketComentario;
use App\Models\TicketEstado;
use App\Models\TicketEstadoHistorial;
use App\Models\TicketEvento;
use App\Models\TipoComentario;
use App\Models\TipoEventoTicket;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Schema;

class Show extends Component
{
    use WithFileUploads;

    public Ticket $ticket;

    public TicketComentarioForm $comentarioForm;

    public TicketAsignacionForm $asignacionForm;

    public TicketCambioEstadoForm $cambioEstadoForm;

    public TicketArchivoForm $archivoForm;

    public bool $mostrarFormularioAsignacion = false;

    public bool $mostrarFormularioCambioEstado = false;

    public bool $mostrarFormularioArchivo = false;

    public string $archivoInputKey = '';

    public string $seccionActiva = 'resumen';

    public function mount(int $ticket): void
    {
        $this->ticket = $this->buscarTicket($ticket);

        $tipoComentario = TipoComentario::query()
            ->where('codigo', 'COMENTARIO')
            ->first();

        if ($tipoComentario) {
            $this->comentarioForm->tipo_comentario_id = $tipoComentario->id;
        }

        $this->archivoInputKey = uniqid('archivo_', true);
    }

    public function cambiarSeccion(string $seccion): void
    {
        $seccionesPermitidas = [
            'resumen',
            'estado',
            'asignaciones',
            'adjuntos',
            'comentarios',
        ];

        if (! in_array($seccion, $seccionesPermitidas, true)) {
            return;
        }

        $this->seccionActiva = $seccion;
    }

    public function guardarComentario(): void
    {
        $datos = $this->comentarioForm->validate();

        $comentario = TicketComentario::query()->create([
            'ticket_id' => $this->ticket->id,
            'usuario_id' => Auth::id(),
            'tipo_comentario_id' => $datos['tipo_comentario_id'],
            'comentario' => $datos['comentario'],
            'es_interno' => $datos['es_interno'],
        ]);

        $this->registrarEvento(
            'COMENTARIO_AGREGADO',
            $datos['es_interno']
                ? 'Comentario interno agregado al ticket.'
                : 'Comentario agregado al ticket.',
            [
                'comentario_id' => $comentario->id,
                'tipo_comentario_id' => $datos['tipo_comentario_id'],
                'es_interno' => $datos['es_interno'],
            ]
        );

        $this->comentarioForm->resetear();

        $tipoComentario = TipoComentario::query()
            ->where('codigo', 'COMENTARIO')
            ->first();

        if ($tipoComentario) {
            $this->comentarioForm->tipo_comentario_id = $tipoComentario->id;
        }

        session()->flash('mensaje', 'Comentario agregado correctamente.');
    }

    public function eliminarComentario(int $comentarioId): void
    {
        try {
            $comentario = TicketComentario::query()
                ->where('ticket_id', $this->ticket->id)
                ->findOrFail($comentarioId);

            $comentario->delete();

            session()->flash('mensaje', 'Comentario eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este comentario porque tiene registros relacionados.'
            );
        }
    }

    public function crearAsignacion(): void
    {
        $this->asignacionForm->resetear();
        $this->resetErrorBag();

        $this->mostrarFormularioAsignacion = true;
    }

    public function guardarAsignacion(): void
    {
        $datos = $this->asignacionForm->validate();

        if ($this->asignacionForm->id) {
            $asignacion = TicketAsignacion::query()
                ->where('ticket_id', $this->ticket->id)
                ->findOrFail($this->asignacionForm->id);

            $datos['fecha_liberacion'] = $datos['es_asignacion_actual'] ? null : now();

            $asignacion->update($datos);

            $this->registrarEvento(
                'REASIGNADO',
                'Asignación del ticket actualizada.',
                [
                    'asignacion_id' => $asignacion->id,
                    'equipo_soporte_id' => $datos['equipo_soporte_id'],
                    'tecnico_usuario_id' => $datos['tecnico_usuario_id'],
                    'es_asignacion_actual' => $datos['es_asignacion_actual'],
                ]
            );

            session()->flash('mensaje', 'Asignación actualizada correctamente.');
        } else {
            $asignacion = TicketAsignacion::query()->create([
                'ticket_id' => $this->ticket->id,
                'equipo_soporte_id' => $datos['equipo_soporte_id'],
                'tecnico_usuario_id' => $datos['tecnico_usuario_id'],
                'asignado_por_usuario_id' => Auth::id(),
                'fecha_asignacion' => now(),
                'fecha_liberacion' => $datos['es_asignacion_actual'] ? null : now(),
                'motivo_liberacion' => $datos['motivo_liberacion'],
                'es_asignacion_actual' => $datos['es_asignacion_actual'],
            ]);

            $this->registrarEvento(
                'ASIGNADO',
                'Ticket asignado a un equipo de soporte.',
                [
                    'asignacion_id' => $asignacion->id,
                    'equipo_soporte_id' => $datos['equipo_soporte_id'],
                    'tecnico_usuario_id' => $datos['tecnico_usuario_id'],
                    'es_asignacion_actual' => $datos['es_asignacion_actual'],
                ]
            );

            session()->flash('mensaje', 'Ticket asignado correctamente.');
        }

        $this->asignacionForm->resetear();
        $this->mostrarFormularioAsignacion = false;
    }

    public function editarAsignacion(int $asignacionId): void
    {
        $asignacion = TicketAsignacion::query()
            ->where('ticket_id', $this->ticket->id)
            ->findOrFail($asignacionId);

        $this->asignacionForm->setTicketAsignacion($asignacion);
        $this->resetErrorBag();

        $this->mostrarFormularioAsignacion = true;
    }

    public function cancelarAsignacion(): void
    {
        $this->asignacionForm->resetear();
        $this->resetErrorBag();

        $this->mostrarFormularioAsignacion = false;
    }

    public function eliminarAsignacion(int $asignacionId): void
    {
        try {
            $asignacion = TicketAsignacion::query()
                ->where('ticket_id', $this->ticket->id)
                ->findOrFail($asignacionId);

            $asignacion->delete();

            session()->flash('mensaje', 'Asignación eliminada correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar esta asignación porque tiene registros relacionados.'
            );
        }
    }

    public function mostrarCambioEstado(): void
    {
        $this->cambioEstadoForm->estado_id = $this->ticket->estado_id;
        $this->cambioEstadoForm->observacion = null;
        $this->resetErrorBag();

        $this->mostrarFormularioCambioEstado = true;
    }

    public function cancelarCambioEstado(): void
    {
        $this->cambioEstadoForm->resetear();
        $this->resetErrorBag();

        $this->mostrarFormularioCambioEstado = false;
    }

    public function guardarCambioEstado(): void
    {
        $datos = $this->cambioEstadoForm->validate();

        $estadoAnteriorId = $this->ticket->estado_id;

        if ((int) $estadoAnteriorId === (int) $datos['estado_id']) {
            session()->flash('error', 'El ticket ya se encuentra en el estado seleccionado.');

            return;
        }

        $estadoAnterior = TicketEstado::query()->find($estadoAnteriorId);

        $estadoNuevo = TicketEstado::query()
            ->findOrFail($datos['estado_id']);

        $datosTicket = [
            'estado_id' => $estadoNuevo->id,
        ];

        if ($estadoNuevo->codigo === 'RESUELTO') {
            $datosTicket['fecha_resolucion'] = now();
        }

        if ($estadoNuevo->codigo === 'CERRADO') {
            $datosTicket['fecha_cierre'] = now();
        }

        if ($estadoNuevo->codigo === 'CANCELADO') {
            $datosTicket['fecha_cancelacion'] = now();
        }

        if ($estadoNuevo->codigo === 'REABIERTO') {
            $datosTicket['es_reabierto'] = true;
            $datosTicket['cantidad_reaperturas'] = ((int) $this->ticket->cantidad_reaperturas) + 1;
            $datosTicket['fecha_cierre'] = null;
            $datosTicket['fecha_resolucion'] = null;
            $datosTicket['fecha_cancelacion'] = null;
        }

        $this->ticket->update($datosTicket);

        TicketEstadoHistorial::query()->create([
            'ticket_id' => $this->ticket->id,
            'estado_anterior_id' => $estadoAnterior?->id,
            'estado_nuevo_id' => $estadoNuevo->id,
            'cambiado_por_usuario_id' => Auth::id(),
            'comentario' => $datos['observacion'],
        ]);

        $this->registrarEvento(
            'CAMBIO_ESTADO',
            'Cambio de estado: '
                . ($estadoAnterior?->nombre ?: 'Sin estado')
                . ' → '
                . $estadoNuevo->nombre,
            [
                'estado_anterior_id' => $estadoAnterior?->id,
                'estado_anterior' => $estadoAnterior?->nombre,
                'estado_nuevo_id' => $estadoNuevo->id,
                'estado_nuevo' => $estadoNuevo->nombre,
            ]
        );

        $this->ticket = $this->buscarTicket($this->ticket->id);

        $this->cambioEstadoForm->resetear();
        $this->mostrarFormularioCambioEstado = false;

        session()->flash('mensaje', 'Estado del ticket actualizado correctamente.');
    }

    public function crearArchivo(): void
    {
        $this->archivoForm->resetear();
        $this->resetErrorBag();

        $this->archivoInputKey = uniqid('archivo_', true);
        $this->mostrarFormularioArchivo = true;
    }

    public function cancelarArchivo(): void
    {
        $this->archivoForm->resetear();
        $this->resetErrorBag();

        $this->archivoInputKey = uniqid('archivo_', true);
        $this->mostrarFormularioArchivo = false;
    }

    public function guardarArchivo(): void
    {
        $datos = $this->archivoForm->validate();

        $archivoSubido = $datos['archivo'];

        $nombreOriginal = $archivoSubido->getClientOriginalName();
        $extension = $archivoSubido->getClientOriginalExtension();
        $mimeType = $archivoSubido->getMimeType();
        $tamanioBytes = $archivoSubido->getSize();

        $nombreGuardado = Str::uuid()->toString();

        if ($extension) {
            $nombreGuardado .= '.' . $extension;
        }

        $carpeta = 'tickets/' . $this->ticket->codigo;

        $ruta = $archivoSubido->storeAs(
            $carpeta,
            $nombreGuardado,
            'public'
        );

        $archivo = Archivo::query()->create([
            'nombre_original' => $nombreOriginal,
            'nombre_guardado' => $nombreGuardado,
            'ruta' => $ruta,
            'disco' => 'public',
            'mime_type' => $mimeType,
            'extension' => $extension,
            'tamanio_bytes' => $tamanioBytes,
            'subido_por_usuario_id' => Auth::id(),
        ]);

        TicketArchivo::query()->create([
            'ticket_id' => $this->ticket->id,
            'archivo_id' => $archivo->id,
        ]);

        $this->registrarEvento(
            'ADJUNTO_AGREGADO',
            'Archivo adjunto agregado: ' . $nombreOriginal,
            [
                'archivo_id' => $archivo->id,
                'nombre_original' => $nombreOriginal,
            ]
        );

        $this->archivoForm->resetear();
        $this->archivoInputKey = uniqid('archivo_', true);
        $this->mostrarFormularioArchivo = false;

        session()->flash('mensaje', 'Archivo adjuntado correctamente.');
    }

    public function eliminarArchivo(int $ticketArchivoId): void
    {
        try {
            $ticketArchivo = TicketArchivo::query()
                ->with('archivo')
                ->where('ticket_id', $this->ticket->id)
                ->findOrFail($ticketArchivoId);

            $archivo = $ticketArchivo->archivo;

            $ticketArchivo->delete();

            if ($archivo) {
                $sigueRelacionado = TicketArchivo::query()
                    ->where('archivo_id', $archivo->id)
                    ->exists();

                if (! $sigueRelacionado) {
                    if (
                        $archivo->ruta &&
                        Storage::disk($archivo->disco ?: 'public')->exists($archivo->ruta)
                    ) {
                        Storage::disk($archivo->disco ?: 'public')->delete($archivo->ruta);
                    }

                    $archivo->delete();
                }
            }

            session()->flash('mensaje', 'Archivo eliminado correctamente.');
        } catch (QueryException) {
            session()->flash(
                'error',
                'No se puede eliminar este archivo porque tiene registros relacionados.'
            );
        }
    }

    private function registrarEvento(string $codigoTipoEvento, string $descripcion, ?array $datos = null): void
    {
        $tipoEvento = TipoEventoTicket::query()
            ->where('codigo', $codigoTipoEvento)
            ->first();

        if (! $tipoEvento) {
            return;
        }

        $payload = [
            'ticket_id' => $this->ticket->id,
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
    private function buscarTicket(int $ticketId): Ticket
    {
        return Ticket::query()
            ->with([
                'organizacion',
                'sede',
                'departamento',
                'solicitante',
                'solicitante.cargo',
                'solicitante.departamento',
                'tipo',
                'categoria',
                'estado',
                'prioridad',
                'impacto',
                'urgencia',
                'creadoPor',
                'creadoPor.persona',
            ])
            ->findOrFail($ticketId);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $tiposComentario = TipoComentario::query()
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $comentarios = TicketComentario::query()
            ->with([
                'usuario',
                'usuario.persona',
                'tipoComentario',
            ])
            ->where('ticket_id', $this->ticket->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $equiposSoporte = EquipoSoporte::query()
            ->where('organizacion_id', $this->ticket->organizacion_id)
            ->where('es_activo', true)
            ->orderBy('nombre')
            ->get();

        $usuarios = Usuario::query()
            ->with('persona')
            ->whereHas('persona', function ($query) {
                $query->where('organizacion_id', $this->ticket->organizacion_id);
            })
            ->orderBy('nombre_usuario')
            ->get();

        $asignaciones = TicketAsignacion::query()
            ->with([
                'equipoSoporte',
                'tecnico',
                'tecnico.persona',
                'asignadoPor',
                'asignadoPor.persona',
            ])
            ->where('ticket_id', $this->ticket->id)
            ->orderBy('created_at', 'desc')
            ->get();
        $estados = TicketEstado::query()
            ->where('es_activo', true)
            ->orderBy('orden')
            ->get();

        $historialEstados = TicketEstadoHistorial::query()
            ->with([
                'estadoAnterior',
                'estadoNuevo',
                'cambiadoPor',
                'cambiadoPor.persona',
            ])
            ->where('ticket_id', $this->ticket->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $eventos = TicketEvento::query()
            ->with([
                'tipoEvento',
                'usuario',
                'usuario.persona',
            ])
            ->where('ticket_id', $this->ticket->id)
            ->orderBy('fecha_evento', 'desc')
            ->get();

        $ticketArchivos = TicketArchivo::query()
            ->with([
                'archivo',
                'archivo.subidoPor',
                'archivo.subidoPor.persona',
            ])
            ->where('ticket_id', $this->ticket->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.admin.tickets.show', [
            'tiposComentario' => $tiposComentario,
            'comentarios' => $comentarios,
            'equiposSoporte' => $equiposSoporte,
            'usuarios' => $usuarios,
            'asignaciones' => $asignaciones,
            'estados' => $estados,
            'historialEstados' => $historialEstados,
            'eventos' => $eventos,
            'ticketArchivos' => $ticketArchivos,
        ]);
    }
}
