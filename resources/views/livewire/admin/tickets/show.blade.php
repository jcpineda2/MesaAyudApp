<div class="min-h-screen bg-slate-100 px-4 py-6 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 p-6 text-white sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0 max-w-4xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-slate-950">
                                {{ $ticket->codigo }}
                            </span>

                            <span class="rounded-full bg-blue-400/15 px-3 py-1 text-xs font-black text-blue-100 ring-1 ring-blue-200/20">
                                {{ $ticket->estado?->nombre ?: 'Sin estado' }}
                            </span>

                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black text-white ring-1 ring-white/15">
                                {{ $ticket->prioridad?->nombre ?: 'Sin prioridad' }}
                            </span>
                        </div>

                        <h1 class="mt-5 text-3xl font-black tracking-tight sm:text-4xl">
                            {{ $ticket->asunto }}
                        </h1>

                        <p class="mt-3 max-w-3xl text-sm leading-6 text-slate-300">
                            Detalle, seguimiento, asignaciones, adjuntos y comentarios del ticket.
                        </p>
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row lg:justify-end">
                        <a href="{{ route('admin.tickets.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-black text-white backdrop-blur transition hover:bg-white/15">
                            Volver al listado
                        </a>

                        @can('tickets.cambiar_estado')
                            <button type="button" wire:click="mostrarCambioEstado"
                                class="inline-flex justify-center rounded-2xl bg-white px-4 py-2.5 text-sm font-black text-slate-950 shadow-sm transition hover:bg-blue-50">
                                Cambiar estado
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4 sm:p-6">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Apertura</p>
                    <p class="mt-2 text-sm font-black text-slate-950">{{ $ticket->fecha_apertura?->format('d/m/Y H:i') ?: 'Sin fecha' }}</p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Solicitante</p>
                    <p class="mt-2 truncate text-sm font-black text-slate-950">
                        {{ $ticket->solicitante?->nombres }} {{ $ticket->solicitante?->apellidos }}
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Asignaciones</p>
                    <p class="mt-2 text-2xl font-black text-slate-950">{{ $asignaciones->count() }}</p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Actividad</p>
                    <p class="mt-2 text-2xl font-black text-slate-950">{{ $comentarios->count() + $eventos->count() }}</p>
                </div>
            </div>
        </header>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-2 shadow-sm">
            <div class="flex gap-2 overflow-x-auto">
                <button type="button" wire:click="cambiarSeccion('resumen')" @class([
                    'whitespace-nowrap rounded-2xl px-4 py-2.5 text-sm font-black transition',
                    'bg-slate-950 text-white shadow-sm' => $seccionActiva === 'resumen',
                    'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => $seccionActiva !== 'resumen',
                ])>
                    Resumen
                </button>

                <button type="button" wire:click="cambiarSeccion('estado')" @class([
                    'whitespace-nowrap rounded-2xl px-4 py-2.5 text-sm font-black transition',
                    'bg-slate-950 text-white shadow-sm' => $seccionActiva === 'estado',
                    'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => $seccionActiva !== 'estado',
                ])>
                    Estado
                </button>

                @can('asignaciones.ver')
                    <button type="button" wire:click="cambiarSeccion('asignaciones')" @class([
                        'whitespace-nowrap rounded-2xl px-4 py-2.5 text-sm font-black transition',
                        'bg-slate-950 text-white shadow-sm' => $seccionActiva === 'asignaciones',
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => $seccionActiva !== 'asignaciones',
                    ])>
                        Asignaciones
                        <span @class([
                            'ml-1 rounded-full px-2 py-0.5 text-xs',
                            'bg-white/15 text-white' => $seccionActiva === 'asignaciones',
                            'bg-slate-200 text-slate-700' => $seccionActiva !== 'asignaciones',
                        ])>{{ $asignaciones->count() }}</span>
                    </button>
                @endcan

                @can('adjuntos.ver')
                    <button type="button" wire:click="cambiarSeccion('adjuntos')" @class([
                        'whitespace-nowrap rounded-2xl px-4 py-2.5 text-sm font-black transition',
                        'bg-slate-950 text-white shadow-sm' => $seccionActiva === 'adjuntos',
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => $seccionActiva !== 'adjuntos',
                    ])>
                        Adjuntos
                        <span @class([
                            'ml-1 rounded-full px-2 py-0.5 text-xs',
                            'bg-white/15 text-white' => $seccionActiva === 'adjuntos',
                            'bg-slate-200 text-slate-700' => $seccionActiva !== 'adjuntos',
                        ])>{{ $ticketArchivos->count() }}</span>
                    </button>
                @endcan

                @can('comentarios.ver')
                    <button type="button" wire:click="cambiarSeccion('comentarios')" @class([
                        'whitespace-nowrap rounded-2xl px-4 py-2.5 text-sm font-black transition',
                        'bg-slate-950 text-white shadow-sm' => $seccionActiva === 'comentarios',
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-950' => $seccionActiva !== 'comentarios',
                    ])>
                        Comentarios
                        <span @class([
                            'ml-1 rounded-full px-2 py-0.5 text-xs',
                            'bg-white/15 text-white' => $seccionActiva === 'comentarios',
                            'bg-slate-200 text-slate-700' => $seccionActiva !== 'comentarios',
                        ])>{{ $comentarios->count() }}</span>
                    </button>
                @endcan
            </div>
        </section>

        @if (session('mensaje'))
            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-700 shadow-sm">
                {{ session('mensaje') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-3xl border border-red-200 bg-red-50 p-4 text-sm font-bold text-red-700 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($seccionActiva === 'resumen')
            <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Descripción</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-950">Detalle de la solicitud</h2>

                    <p class="mt-5 whitespace-pre-line text-sm leading-7 text-slate-700">
                        {{ $ticket->descripcion }}
                    </p>
                </section>

                <aside class="space-y-6">
                    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Solicitante</p>

                        <div class="mt-5 space-y-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Nombre</p>
                                <p class="mt-1 font-black text-slate-950">{{ $ticket->solicitante?->nombres }} {{ $ticket->solicitante?->apellidos }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Documento</p>
                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ $ticket->solicitante?->numero_documento ?: 'Sin documento' }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Contacto</p>
                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ $ticket->solicitante?->email ?: 'Sin email' }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $ticket->solicitante?->telefono ?: 'Sin teléfono' }}</p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Contexto</p>

                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between gap-4"><span class="font-semibold text-slate-500">Organización</span><span class="text-right font-black text-slate-900">{{ $ticket->organizacion?->nombre ?: 'Sin organización' }}</span></div>
                            <div class="flex justify-between gap-4"><span class="font-semibold text-slate-500">Sede</span><span class="text-right font-black text-slate-900">{{ $ticket->sede?->nombre ?: 'Sin sede' }}</span></div>
                            <div class="flex justify-between gap-4"><span class="font-semibold text-slate-500">Departamento</span><span class="text-right font-black text-slate-900">{{ $ticket->departamento?->nombre ?: 'Sin departamento' }}</span></div>
                            <div class="flex justify-between gap-4"><span class="font-semibold text-slate-500">Tipo</span><span class="text-right font-black text-slate-900">{{ $ticket->tipo?->nombre ?: 'Sin tipo' }}</span></div>
                            <div class="flex justify-between gap-4"><span class="font-semibold text-slate-500">Categoría</span><span class="text-right font-black text-slate-900">{{ $ticket->categoria?->nombre ?: 'Sin categoría' }}</span></div>
                        </div>
                    </section>
                </aside>
            </div>
        @endif

        @if ($seccionActiva === 'estado')
            <div class="space-y-6">
                @can('tickets.cambiar_estado')
                    @if ($mostrarFormularioCambioEstado)
                        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="mb-6">
                                <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Cambio de estado</p>
                                <h2 class="mt-2 text-2xl font-black text-slate-950">Actualizar estado del ticket</h2>
                            </div>

                            <form wire:submit="guardarCambioEstado" class="space-y-5">
                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-black text-slate-700">Nuevo estado</label>
                                        <select wire:model="cambioEstadoForm.estado_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                            <option value="">Seleccione estado</option>
                                            @foreach ($estados as $estado)
                                                <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('cambioEstadoForm.estado_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-black text-slate-700">Observación</label>
                                        <textarea rows="3" wire:model="cambioEstadoForm.observacion" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="Motivo u observación del cambio..."></textarea>
                                        @error('cambioEstadoForm.observacion') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                    <button type="button" wire:click="cancelarCambioEstado" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">Cancelar</button>
                                    <button type="submit" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Guardar cambio</button>
                                </div>
                            </form>
                        </section>
                    @endif
                @endcan

                <div class="grid gap-6 lg:grid-cols-2">
                    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-2xl font-black text-slate-950">Historial de estados</h2>
                        <div class="mt-6 space-y-4">
                            @forelse ($historialEstados as $historial)
                                <article class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700">{{ $historial->estadoAnterior?->nombre ?: 'Inicial' }}</span>
                                        <span class="text-slate-400">→</span>
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-black text-blue-700">{{ $historial->estadoNuevo?->nombre ?: 'Sin estado' }}</span>
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600">{{ $historial->comentario ?: 'Sin comentario.' }}</p>
                                    <p class="mt-3 text-xs font-semibold text-slate-500">{{ $historial->created_at?->format('d/m/Y H:i') }} · {{ $historial->cambiadoPor?->persona?->nombres ?? $historial->cambiadoPor?->nombre_usuario ?? 'Sistema' }}</p>
                                </article>
                            @empty
                                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">No hay historial de estados.</div>
                            @endforelse
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-2xl font-black text-slate-950">Eventos</h2>
                        <div class="mt-6 space-y-4">
                            @forelse ($eventos as $evento)
                                <article class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                    <p class="text-sm font-black text-slate-950">{{ $evento->tipoEvento?->nombre ?: 'Evento' }}</p>
                                    <p class="mt-2 text-sm text-slate-600">{{ $evento->descripcion }}</p>
                                    <p class="mt-3 text-xs font-semibold text-slate-500">{{ $evento->fecha_evento?->format('d/m/Y H:i') }} · {{ $evento->usuario?->persona?->nombres ?? $evento->usuario?->nombre_usuario ?? 'Sistema' }}</p>
                                </article>
                            @empty
                                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">No hay eventos registrados.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        @endif

        @can('asignaciones.ver')
            @if ($seccionActiva === 'asignaciones')
                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Asignaciones</p>
                            <h2 class="mt-2 text-2xl font-black text-slate-950">Equipos y técnicos asignados</h2>
                        </div>

                        @can('asignaciones.crear')
                            <button type="button" wire:click="crearAsignacion" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Nueva asignación</button>
                        @endcan
                    </div>

                    @can('asignaciones.crear')
                        @if ($mostrarFormularioAsignacion)
                            <form wire:submit="guardarAsignacion" class="mb-6 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-black text-slate-700">Equipo</label>
                                        <select wire:model="asignacionForm.equipo_soporte_id" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                            <option value="">Seleccione equipo</option>
                                            @foreach ($equiposSoporte as $equipo)
                                                <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('asignacionForm.equipo_soporte_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-black text-slate-700">Técnico</label>
                                        <select wire:model="asignacionForm.tecnico_usuario_id" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                            <option value="">Sin técnico específico</option>
                                            @foreach ($usuarios as $usuario)
                                                <option value="{{ $usuario->id }}">{{ $usuario->persona?->nombres }} {{ $usuario->persona?->apellidos }} - {{ $usuario->nombre_usuario }}</option>
                                            @endforeach
                                        </select>
                                        @error('asignacionForm.tecnico_usuario_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="mt-5 grid gap-5 md:grid-cols-[1fr_220px]">
                                    <div>
                                        <label class="mb-2 block text-sm font-black text-slate-700">Motivo de liberación</label>
                                        <textarea rows="3" wire:model="asignacionForm.motivo_liberacion" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100" placeholder="Opcional..."></textarea>
                                        @error('asignacionForm.motivo_liberacion') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <label class="flex items-center gap-3 self-start rounded-2xl border border-slate-200 bg-white p-4 text-sm font-black text-slate-700">
                                        <input type="checkbox" wire:model="asignacionForm.es_asignacion_actual" class="h-4 w-4 rounded border-slate-300">
                                        Asignación actual
                                    </label>
                                </div>

                                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                    <button type="button" wire:click="cancelarAsignacion" class="rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-100">Cancelar</button>
                                    <button type="submit" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Guardar asignación</button>
                                </div>
                            </form>
                        @endif
                    @endcan

                    <div class="space-y-4">
                        @forelse ($asignaciones as $asignacion)
                            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-black text-slate-950">{{ $asignacion->equipoSoporte?->nombre ?: 'Sin equipo' }}</p>
                                            @if ($asignacion->es_asignacion_actual)
                                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700">Actual</span>
                                            @endif
                                        </div>

                                        <p class="mt-2 text-sm font-semibold text-slate-700">Técnico: {{ $asignacion->tecnico?->persona?->nombres ?? $asignacion->tecnico?->nombre_usuario ?? 'Sin técnico' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Asignado: {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') ?: $asignacion->created_at?->format('d/m/Y H:i') }}</p>

                                        @if ($asignacion->motivo_liberacion)
                                            <p class="mt-3 text-sm text-slate-600">{{ $asignacion->motivo_liberacion }}</p>
                                        @endif
                                    </div>

                                    <div class="flex justify-end gap-2">
                                        @can('asignaciones.crear')
                                            <button type="button" wire:click="editarAsignacion({{ $asignacion->id }})" class="rounded-2xl bg-slate-950 px-3 py-2 text-xs font-black text-white transition hover:bg-slate-800">Editar</button>
                                        @endcan

                                        @can('asignaciones.liberar')
                                            <button type="button" wire:click="eliminarAsignacion({{ $asignacion->id }})" wire:confirm="¿Eliminar esta asignación?" class="rounded-2xl bg-red-600 px-3 py-2 text-xs font-black text-white transition hover:bg-red-500">Eliminar</button>
                                        @endcan
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">Este ticket todavía no tiene asignaciones.</div>
                        @endforelse
                    </div>
                </section>
            @endif
        @endcan

        @can('adjuntos.ver')
            @if ($seccionActiva === 'adjuntos')
                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Adjuntos</p>
                            <h2 class="mt-2 text-2xl font-black text-slate-950">Archivos del ticket</h2>
                        </div>

                        @can('adjuntos.subir')
                            <button type="button" wire:click="crearArchivo" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Adjuntar archivo</button>
                        @endcan
                    </div>

                    @can('adjuntos.subir')
                        @if ($mostrarFormularioArchivo)
                            <form wire:submit="guardarArchivo" class="mb-6 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <label class="mb-2 block text-sm font-black text-slate-700">Archivo</label>
                                <input key="{{ $archivoInputKey }}" type="file" wire:model="archivoForm.archivo" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-sm file:font-black file:text-white hover:file:bg-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-100">

                                <p class="mt-2 text-xs text-slate-500">Tamaño máximo permitido: 10 MB.</p>
                                @error('archivoForm.archivo') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                <div wire:loading wire:target="archivoForm.archivo" class="mt-2 text-sm font-semibold text-blue-700">Cargando archivo...</div>

                                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                    <button type="button" wire:click="cancelarArchivo" class="rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-100">Cancelar</button>
                                    <button type="submit" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Guardar archivo</button>
                                </div>
                            </form>
                        @endif
                    @endcan

                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse ($ticketArchivos as $ticketArchivo)
                            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <p class="font-black text-slate-950">{{ $ticketArchivo->archivo?->nombre_original ?: 'Archivo sin nombre' }}</p>
                                <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                                    <span>{{ strtoupper($ticketArchivo->archivo?->extension ?: 'archivo') }}</span>
                                    <span>·</span>
                                    <span>{{ number_format(($ticketArchivo->archivo?->tamano_bytes ?? 0) / 1024, 2, ',', '.') }} KB</span>
                                    <span>·</span>
                                    <span>{{ $ticketArchivo->created_at?->format('d/m/Y H:i') }}</span>
                                </div>

                                <p class="mt-2 text-xs text-slate-500">Por: {{ $ticketArchivo->archivo?->subidoPor?->persona?->nombres ?? $ticketArchivo->archivo?->subidoPor?->nombre_usuario ?? 'Sistema / sin usuario' }}</p>

                                <div class="mt-4 flex justify-end gap-2">
                                    @if ($ticketArchivo->archivo?->ruta)
                                        <a href="{{ asset('storage/' . $ticketArchivo->archivo->ruta) }}" target="_blank" class="rounded-2xl border border-slate-200 bg-white px-3 py-2 text-xs font-black text-slate-700 transition hover:bg-slate-100">Ver</a>
                                    @endif

                                    @can('adjuntos.eliminar')
                                        <button type="button" wire:click="eliminarArchivo({{ $ticketArchivo->id }})" wire:confirm="¿Eliminar este archivo adjunto?" class="rounded-2xl bg-red-600 px-3 py-2 text-xs font-black text-white transition hover:bg-red-500">Eliminar</button>
                                    @endcan
                                </div>
                            </article>
                        @empty
                            <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500 md:col-span-2">Este ticket todavía no tiene archivos adjuntos.</div>
                        @endforelse
                    </div>
                </section>
            @endif
        @endcan

        @can('comentarios.ver')
            @if ($seccionActiva === 'comentarios')
                <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
                    @can('comentarios.crear')
                        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-24 lg:self-start">
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">Comentarios</p>
                            <h2 class="mt-2 text-2xl font-black text-slate-950">Agregar comentario</h2>

                            <form wire:submit="guardarComentario" class="mt-6 space-y-5">
                                <div>
                                    <label class="mb-2 block text-sm font-black text-slate-700">Tipo</label>
                                    <select wire:model="comentarioForm.tipo_comentario_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                        <option value="">Seleccione tipo</option>
                                        @foreach ($tiposComentario as $tipoComentario)
                                            <option value="{{ $tipoComentario->id }}">{{ $tipoComentario->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('comentarioForm.tipo_comentario_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                </div>

                                @can('comentarios.crear_internos')
                                    <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-black text-slate-700">
                                        <input type="checkbox" wire:model="comentarioForm.es_interno" class="h-4 w-4 rounded border-slate-300">
                                        Comentario interno
                                    </label>
                                @endcan

                                <div>
                                    <label class="mb-2 block text-sm font-black text-slate-700">Comentario</label>
                                    <textarea rows="6" wire:model="comentarioForm.comentario" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="Escribe el comentario..."></textarea>
                                    @error('comentarioForm.comentario') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" class="w-full rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-slate-800">Guardar comentario</button>
                            </form>
                        </section>
                    @endcan

                    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-2xl font-black text-slate-950">Historial de comentarios</h2>

                        <div class="mt-6 space-y-4">
                            @forelse ($comentarios as $comentario)
                                @continue($comentario->es_interno && ! auth()->user()?->can('comentarios.ver_internos'))

                                <article @class([
                                    'rounded-3xl border p-5',
                                    'border-amber-200 bg-amber-50' => $comentario->es_interno,
                                    'border-slate-200 bg-slate-50' => ! $comentario->es_interno,
                                ])>
                                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="font-black text-slate-950">{{ $comentario->tipoComentario?->nombre ?: 'Comentario' }}</p>
                                                @if ($comentario->es_interno)
                                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Interno</span>
                                                @endif
                                            </div>

                                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $comentario->comentario }}</p>

                                            <p class="mt-3 text-xs font-semibold text-slate-500">
                                                {{ $comentario->created_at?->format('d/m/Y H:i') }} · {{ $comentario->usuario?->persona?->nombres ?? $comentario->usuario?->nombre_usuario ?? 'Sistema' }}
                                            </p>
                                        </div>

                                        @can('comentarios.eliminar')
                                            <button type="button" wire:click="eliminarComentario({{ $comentario->id }})" wire:confirm="¿Eliminar este comentario?" class="rounded-2xl bg-red-600 px-3 py-2 text-xs font-black text-white transition hover:bg-red-500">Eliminar</button>
                                        @endcan
                                    </div>
                                </article>
                            @empty
                                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">Este ticket todavía no tiene comentarios.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            @endif
        @endcan
    </div>
</div>
