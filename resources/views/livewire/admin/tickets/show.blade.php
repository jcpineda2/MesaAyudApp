<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Header principal --}}
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-slate-900 px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-white">
                            {{ $ticket->codigo }}
                        </span>

                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                            {{ $ticket->estado?->nombre ?: 'Sin estado' }}
                        </span>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                            {{ $ticket->prioridad?->nombre ?: 'Sin prioridad' }}
                        </span>
                    </div>

                    <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-950">
                        {{ $ticket->asunto }}
                    </h1>

                    <p class="mt-2 max-w-3xl text-sm text-slate-500">
                        Detalle general del ticket registrado en la mesa de ayuda.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <a
                        href="{{ route('admin.tickets.index') }}"
                        class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                    >
                        Volver al listado
                    </a>
                </div>
            </div>
        </header>

        {{-- Pestañas --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-2 shadow-sm">
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    wire:click="cambiarSeccion('resumen')"
                    @class([
                        'rounded-2xl px-4 py-2.5 text-sm font-bold transition',
                        'bg-slate-900 text-white' => $seccionActiva === 'resumen',
                        'text-slate-600 hover:bg-slate-100' => $seccionActiva !== 'resumen',
                    ])
                >
                    Resumen
                </button>

                <button
                    type="button"
                    wire:click="cambiarSeccion('estado')"
                    @class([
                        'rounded-2xl px-4 py-2.5 text-sm font-bold transition',
                        'bg-slate-900 text-white' => $seccionActiva === 'estado',
                        'text-slate-600 hover:bg-slate-100' => $seccionActiva !== 'estado',
                    ])
                >
                    Estado
                </button>

                <button
                    type="button"
                    wire:click="cambiarSeccion('asignaciones')"
                    @class([
                        'rounded-2xl px-4 py-2.5 text-sm font-bold transition',
                        'bg-slate-900 text-white' => $seccionActiva === 'asignaciones',
                        'text-slate-600 hover:bg-slate-100' => $seccionActiva !== 'asignaciones',
                    ])
                >
                    Asignaciones

                    <span @class([
                        'ml-1 rounded-full px-2 py-0.5 text-xs',
                        'bg-white/20 text-white' => $seccionActiva === 'asignaciones',
                        'bg-slate-200 text-slate-700' => $seccionActiva !== 'asignaciones',
                    ])>
                        {{ $asignaciones->count() }}
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="cambiarSeccion('adjuntos')"
                    @class([
                        'rounded-2xl px-4 py-2.5 text-sm font-bold transition',
                        'bg-slate-900 text-white' => $seccionActiva === 'adjuntos',
                        'text-slate-600 hover:bg-slate-100' => $seccionActiva !== 'adjuntos',
                    ])
                >
                    Adjuntos

                    <span @class([
                        'ml-1 rounded-full px-2 py-0.5 text-xs',
                        'bg-white/20 text-white' => $seccionActiva === 'adjuntos',
                        'bg-slate-200 text-slate-700' => $seccionActiva !== 'adjuntos',
                    ])>
                        {{ $ticketArchivos->count() }}
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="cambiarSeccion('comentarios')"
                    @class([
                        'rounded-2xl px-4 py-2.5 text-sm font-bold transition',
                        'bg-slate-900 text-white' => $seccionActiva === 'comentarios',
                        'text-slate-600 hover:bg-slate-100' => $seccionActiva !== 'comentarios',
                    ])
                >
                    Comentarios

                    <span @class([
                        'ml-1 rounded-full px-2 py-0.5 text-xs',
                        'bg-white/20 text-white' => $seccionActiva === 'comentarios',
                        'bg-slate-200 text-slate-700' => $seccionActiva !== 'comentarios',
                    ])>
                        {{ $comentarios->count() }}
                    </span>
                </button>
            </div>
        </section>

        {{-- Alertas --}}
        @if (session('mensaje'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
                {{ session('mensaje') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Resumen --}}
        @if ($seccionActiva === 'resumen')
            <div class="space-y-6">
                <div class="grid gap-6 lg:grid-cols-3">
                    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                        <div class="mb-5">
                            <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                                Descripción
                            </p>

                            <h2 class="mt-2 text-xl font-black text-slate-950">
                                Detalle de la solicitud
                            </h2>
                        </div>

                        <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                            {{ $ticket->descripcion }}
                        </p>
                    </section>

                    <aside class="space-y-6">
                        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                                Solicitante
                            </p>

                            <div class="mt-4 space-y-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                        Nombre
                                    </p>

                                    <p class="mt-1 font-bold text-slate-900">
                                        {{ $ticket->solicitante?->nombres }} {{ $ticket->solicitante?->apellidos }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                        Documento
                                    </p>

                                    <p class="mt-1 text-sm text-slate-700">
                                        {{ $ticket->solicitante?->numero_documento ?: 'Sin documento' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                        Contacto
                                    </p>

                                    <p class="mt-1 text-sm text-slate-700">
                                        {{ $ticket->solicitante?->email ?: 'Sin email' }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $ticket->solicitante?->telefono ?: 'Sin teléfono' }}
                                    </p>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                                Fechas
                            </p>

                            <div class="mt-4 space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-semibold text-slate-500">Apertura</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $ticket->fecha_apertura?->format('d/m/Y H:i') ?: 'Sin fecha' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-semibold text-slate-500">Primera respuesta</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $ticket->fecha_primera_respuesta?->format('d/m/Y H:i') ?: 'Pendiente' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-semibold text-slate-500">Resolución</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $ticket->fecha_resolucion?->format('d/m/Y H:i') ?: 'Pendiente' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-semibold text-slate-500">Cierre</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $ticket->fecha_cierre?->format('d/m/Y H:i') ?: 'Pendiente' }}
                                    </span>
                                </div>
                            </div>
                        </section>
                    </aside>
                </div>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Clasificación
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Datos generales del ticket
                        </h2>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Organización
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->organizacion?->nombre ?: 'Sin organización' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Sede
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->sede?->nombre ?: 'Sin sede' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Departamento
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->departamento?->nombre ?: 'Sin departamento' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Tipo
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->tipo?->nombre ?: 'Sin tipo' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Categoría
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->categoria?->nombre ?: 'Sin categoría' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Prioridad
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->prioridad?->nombre ?: 'Sin prioridad' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Impacto
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->impacto?->nombre ?: 'Sin impacto' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Urgencia
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->urgencia?->nombre ?: 'Sin urgencia' }}
                            </p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Auditoría básica
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Información de creación
                        </h2>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Creado por
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                @if ($ticket->creadoPor?->persona)
                                    {{ $ticket->creadoPor->persona->nombres }} {{ $ticket->creadoPor->persona->apellidos }}
                                @else
                                    {{ $ticket->creadoPor?->nombre_usuario ?: 'Sistema / sin usuario' }}
                                @endif
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Creado
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->created_at?->format('d/m/Y H:i') ?: 'Sin fecha' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                                Última actualización
                            </p>

                            <p class="mt-2 font-bold text-slate-900">
                                {{ $ticket->updated_at?->format('d/m/Y H:i') ?: 'Sin fecha' }}
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        @endif

        {{-- Estado --}}
        @if ($seccionActiva === 'estado')
            <div class="space-y-6">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                                Estado
                            </p>

                            <h2 class="mt-2 text-xl font-black text-slate-950">
                                Cambio de estado del ticket
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Estado actual:
                                <span class="font-bold text-slate-900">
                                    {{ $ticket->estado?->nombre ?: 'Sin estado' }}
                                </span>
                            </p>
                        </div>

                        <button
                            type="button"
                            wire:click="mostrarCambioEstado"
                            class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                        >
                            Cambiar estado
                        </button>
                    </div>

                    @if ($mostrarFormularioCambioEstado)
                        <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <form wire:submit="guardarCambioEstado" class="space-y-5">
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Nuevo estado
                                    </label>

                                    <select
                                        wire:model="cambioEstadoForm.estado_id"
                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                    >
                                        <option value="">Seleccione un estado</option>

                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado->id }}">
                                                {{ $estado->nombre }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('cambioEstadoForm.estado_id')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Observación
                                    </label>

                                    <textarea
                                        rows="3"
                                        wire:model="cambioEstadoForm.observacion"
                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                        placeholder="Motivo o comentario del cambio de estado..."
                                    ></textarea>

                                    @error('cambioEstadoForm.observacion')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                    <button
                                        type="button"
                                        wire:click="cancelarCambioEstado"
                                        class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                                    >
                                        Cancelar
                                    </button>

                                    <button
                                        type="submit"
                                        class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                                    >
                                        Guardar cambio
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @forelse ($historialEstados as $historial)
                            <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                                {{ $historial->estadoAnterior?->nombre ?: 'Sin estado' }}
                                            </span>

                                            <span class="text-xs font-black text-slate-400">
                                                →
                                            </span>

                                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                                {{ $historial->estadoNuevo?->nombre ?: 'Sin estado' }}
                                            </span>
                                        </div>

                                        <p class="mt-3 text-sm font-bold text-slate-900">
                                            @if ($historial->usuario?->persona)
                                                {{ $historial->usuario->persona->nombres }} {{ $historial->usuario->persona->apellidos }}
                                            @else
                                                {{ $historial->usuario?->nombre_usuario ?: 'Sistema / sin usuario' }}
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            {{ $historial->fecha_cambio?->format('d/m/Y H:i') }}
                                        </p>

                                        @if ($historial->observacion)
                                            <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
                                                {{ $historial->observacion }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                                Todavía no hay cambios de estado registrados.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Línea de tiempo
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Eventos del ticket
                        </h2>
                    </div>

                    <div class="space-y-4">
                        @forelse ($eventos as $evento)
                            <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                            {{ $evento->tipoEvento?->nombre ?: 'Evento' }}
                                        </span>

                                        <p class="mt-3 text-sm font-bold text-slate-900">
                                            {{ $evento->descripcion }}
                                        </p>

                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            {{ $evento->fecha_evento?->format('d/m/Y H:i') }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Usuario:
                                            @if ($evento->usuario?->persona)
                                                {{ $evento->usuario->persona->nombres }} {{ $evento->usuario->persona->apellidos }}
                                            @else
                                                {{ $evento->usuario?->nombre_usuario ?: 'Sistema / sin usuario' }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                                Todavía no hay eventos registrados para este ticket.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        @endif

        {{-- Asignaciones --}}
        @if ($seccionActiva === 'asignaciones')
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Asignaciones
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Equipos y técnicos asignados
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Define qué equipo o usuario técnico atenderá este ticket.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="crearAsignacion"
                        class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Nueva asignación
                    </button>
                </div>

                @if ($mostrarFormularioAsignacion)
                    <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <form wire:submit="guardarAsignacion" class="space-y-5">
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Equipo de soporte
                                    </label>

                                    <select
                                        wire:model="asignacionForm.equipo_soporte_id"
                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                    >
                                        <option value="">Seleccione un equipo</option>

                                        @foreach ($equiposSoporte as $equipoSoporte)
                                            <option value="{{ $equipoSoporte->id }}">
                                                {{ $equipoSoporte->nombre }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('asignacionForm.equipo_soporte_id')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">
                                        Usuario asignado
                                    </label>

                                    <select
                                        wire:model="asignacionForm.usuario_asignado_id"
                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                    >
                                        <option value="">Sin usuario específico</option>

                                        @foreach ($usuarios as $usuario)
                                            <option value="{{ $usuario->id }}">
                                                {{ $usuario->nombre_usuario }}

                                                @if ($usuario->persona)
                                                    - {{ $usuario->persona->nombres }} {{ $usuario->persona->apellidos }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('asignacionForm.usuario_asignado_id')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Observación
                                </label>

                                <textarea
                                    rows="3"
                                    wire:model="asignacionForm.observacion"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                    placeholder="Observación breve sobre la asignación..."
                                ></textarea>

                                @error('asignacionForm.observacion')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700">
                                <input
                                    type="checkbox"
                                    wire:model="asignacionForm.es_activa"
                                    class="h-4 w-4 rounded border-slate-300"
                                >

                                Asignación activa
                            </label>

                            @error('asignacionForm.es_activa')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    wire:click="cancelarAsignacion"
                                    class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancelar
                                </button>

                                <button
                                    type="submit"
                                    class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                                >
                                    Guardar asignación
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse ($asignaciones as $asignacion)
                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($asignacion->es_activa)
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                                Activa
                                            </span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                                Inactiva
                                            </span>
                                        @endif

                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                            {{ $asignacion->equipoSoporte?->nombre ?: 'Sin equipo' }}
                                        </span>
                                    </div>

                                    <p class="mt-3 text-sm font-bold text-slate-900">
                                        Técnico:
                                        @if ($asignacion->usuarioAsignado?->persona)
                                            {{ $asignacion->usuarioAsignado->persona->nombres }} {{ $asignacion->usuarioAsignado->persona->apellidos }}
                                        @else
                                            {{ $asignacion->usuarioAsignado?->nombre_usuario ?: 'Sin usuario específico' }}
                                        @endif
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-slate-500">
                                        Asignado:
                                        {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') ?: 'Sin fecha' }}
                                    </p>

                                    @if ($asignacion->fecha_liberacion)
                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            Liberado:
                                            {{ $asignacion->fecha_liberacion->format('d/m/Y H:i') }}
                                        </p>
                                    @endif

                                    @if ($asignacion->observacion)
                                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
                                            {{ $asignacion->observacion }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="editarAsignacion({{ $asignacion->id }})"
                                        class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                    >
                                        Editar
                                    </button>

                                    <button
                                        type="button"
                                        wire:click="eliminarAsignacion({{ $asignacion->id }})"
                                        wire:confirm="¿Eliminar esta asignación?"
                                        class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                            Este ticket todavía no tiene asignaciones.
                        </div>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- Adjuntos --}}
        @if ($seccionActiva === 'adjuntos')
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Adjuntos
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Archivos del ticket
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Adjunta documentos, capturas, comprobantes o evidencias relacionadas al ticket.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="crearArchivo"
                        class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Adjuntar archivo
                    </button>
                </div>

                @if ($mostrarFormularioArchivo)
                    <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <form wire:submit="guardarArchivo" class="space-y-5">
                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Archivo
                                </label>

                                <input
                                    wire:key="{{ $archivoInputKey }}"
                                    type="file"
                                    wire:model="archivoForm.archivo"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition file:mr-4 file:rounded-xl file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Tamaño máximo permitido: 10 MB.
                                </p>

                                @error('archivoForm.archivo')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror

                                <div wire:loading wire:target="archivoForm.archivo" class="mt-2 text-sm font-semibold text-blue-700">
                                    Cargando archivo...
                                </div>
                            </div>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    wire:click="cancelarArchivo"
                                    class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancelar
                                </button>

                                <button
                                    type="submit"
                                    class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                                >
                                    Guardar archivo
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse ($ticketArchivos as $ticketArchivo)
                        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div>
                                    <p class="font-bold text-slate-900">
                                        {{ $ticketArchivo->archivo?->nombre_original ?: 'Archivo sin nombre' }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                                        <span>
                                            {{ strtoupper($ticketArchivo->archivo?->extension ?: 'archivo') }}
                                        </span>

                                        <span>·</span>

                                        <span>
                                            {{ number_format(($ticketArchivo->archivo?->tamanio_bytes ?? 0) / 1024, 2, ',', '.') }} KB
                                        </span>

                                        <span>·</span>

                                        <span>
                                            Subido:
                                            {{ $ticketArchivo->created_at?->format('d/m/Y H:i') }}
                                        </span>
                                    </div>

                                    <p class="mt-2 text-xs text-slate-500">
                                        Por:
                                        @if ($ticketArchivo->archivo?->subidoPor?->persona)
                                            {{ $ticketArchivo->archivo->subidoPor->persona->nombres }}
                                            {{ $ticketArchivo->archivo->subidoPor->persona->apellidos }}
                                        @else
                                            {{ $ticketArchivo->archivo?->subidoPor?->nombre_usuario ?: 'Sistema / sin usuario' }}
                                        @endif
                                    </p>
                                </div>

                                <div class="flex justify-end gap-2">
                                    @if ($ticketArchivo->archivo?->ruta)
                                        <a
                                            href="{{ asset('storage/' . $ticketArchivo->archivo->ruta) }}"
                                            target="_blank"
                                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50"
                                        >
                                            Ver
                                        </a>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="eliminarArchivo({{ $ticketArchivo->id }})"
                                        wire:confirm="¿Eliminar este archivo adjunto?"
                                        class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                            Este ticket todavía no tiene archivos adjuntos.
                        </div>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- Comentarios --}}
        @if ($seccionActiva === 'comentarios')
            <div class="space-y-6">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Comentarios
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Agregar comentario
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Registra avances, respuestas, notas internas o soluciones relacionadas al ticket.
                        </p>
                    </div>

                    <form wire:submit="guardarComentario" class="space-y-5">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Tipo de comentario
                                </label>

                                <select
                                    wire:model="comentarioForm.tipo_comentario_id"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                >
                                    <option value="">Seleccione un tipo</option>

                                    @foreach ($tiposComentario as $tipoComentario)
                                        <option value="{{ $tipoComentario->id }}">
                                            {{ $tipoComentario->nombre }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('comentarioForm.tipo_comentario_id')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-end">
                                <label class="flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="comentarioForm.es_interno"
                                        class="h-4 w-4 rounded border-slate-300"
                                    >

                                    Comentario interno
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Comentario
                            </label>

                            <textarea
                                rows="5"
                                wire:model="comentarioForm.comentario"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Escribe el comentario del ticket..."
                            ></textarea>

                            @error('comentarioForm.comentario')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                            >
                                Guardar comentario
                            </button>
                        </div>
                    </form>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                            Historial de comentarios
                        </p>

                        <h2 class="mt-2 text-xl font-black text-slate-950">
                            Comentarios registrados
                        </h2>
                    </div>

                    <div class="space-y-4">
                        @forelse ($comentarios as $comentario)
                            <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                                {{ $comentario->tipoComentario?->nombre ?: 'Comentario' }}
                                            </span>

                                            @if ($comentario->es_interno)
                                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                                                    Interno
                                                </span>
                                            @else
                                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                                    Público
                                                </span>
                                            @endif
                                        </div>

                                        <p class="mt-3 text-sm font-bold text-slate-900">
                                            @if ($comentario->usuario?->persona)
                                                {{ $comentario->usuario->persona->nombres }} {{ $comentario->usuario->persona->apellidos }}
                                            @else
                                                {{ $comentario->usuario?->nombre_usuario ?: 'Sistema / sin usuario' }}
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs font-semibold text-slate-500">
                                            {{ $comentario->created_at?->format('d/m/Y H:i') }}
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="eliminarComentario({{ $comentario->id }})"
                                        wire:confirm="¿Eliminar este comentario?"
                                        class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                    >
                                        Eliminar
                                    </button>
                                </div>

                                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ $comentario->comentario }}
                                </p>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                                Todavía no hay comentarios registrados para este ticket.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        @endif
    </div>
</div>
