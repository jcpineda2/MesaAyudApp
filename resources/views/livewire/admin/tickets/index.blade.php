<div class="min-h-screen bg-slate-100 px-4 py-6 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 p-6 text-white sm:p-8">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="text-xs font-black uppercase tracking-[0.26em] text-blue-200">
                            Mesa de ayuda
                        </p>

                        <h1 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">
                            Tickets
                        </h1>

                        <p class="mt-3 text-sm leading-6 text-slate-300">
                            Registra, consulta y administra solicitudes de soporte técnico desde una vista centralizada.
                        </p>
                    </div>

                    @can('tickets.crear')
                        <button
                            type="button"
                            wire:click="crear"
                            class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-black text-slate-950 shadow-sm transition hover:bg-blue-50"
                        >
                            Nuevo ticket
                        </button>
                    @endcan
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Total filtrado</p>
                    <p class="mt-2 text-3xl font-black text-slate-950">{{ $tickets->total() }}</p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Página actual</p>
                    <p class="mt-2 text-3xl font-black text-slate-950">{{ $tickets->currentPage() }}</p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Por página</p>
                    <p class="mt-2 text-3xl font-black text-slate-950">{{ $tickets->perPage() }}</p>
                </div>
            </div>
        </header>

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

        @if ($mostrarFormulario)
            <section class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-600">
                            {{ $form->id ? 'Edición' : 'Nuevo registro' }}
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-slate-950">
                            {{ $form->id ? 'Editar ticket' : 'Crear ticket' }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Complete los datos principales de la solicitud.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="cancelar"
                        class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-700 transition hover:bg-slate-50"
                    >
                        Cerrar formulario
                    </button>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Organización</label>
                            <select wire:model.live="form.organizacion_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione organización</option>
                                @foreach ($organizaciones as $organizacion)
                                    <option value="{{ $organizacion->id }}">{{ $organizacion->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.organizacion_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Sede</label>
                            <select wire:model="form.sede_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin sede</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.sede_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Departamento</label>
                            <select wire:model="form.departamento_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin departamento</option>
                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.departamento_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Solicitante</label>
                            <select wire:model="form.solicitante_persona_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione solicitante</option>
                                @foreach ($personas as $persona)
                                    <option value="{{ $persona->id }}">
                                        {{ $persona->numero_documento }} - {{ $persona->nombres }} {{ $persona->apellidos }}
                                    </option>
                                @endforeach
                            </select>
                            @error('form.solicitante_persona_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Categoría</label>
                            <select wire:model="form.categoria_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">Nivel {{ $categoria->nivel }} - {{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.categoria_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Tipo</label>
                            <select wire:model="form.tipo_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione tipo</option>
                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.tipo_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Estado</label>
                            <select wire:model="form.estado_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione estado</option>
                                @foreach ($estados as $estado)
                                    <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.estado_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Prioridad</label>
                            <select wire:model="form.prioridad_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione prioridad</option>
                                @foreach ($prioridades as $prioridad)
                                    <option value="{{ $prioridad->id }}">{{ $prioridad->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.prioridad_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Urgencia</label>
                            <select wire:model="form.urgencia_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin urgencia</option>
                                @foreach ($urgencias as $urgencia)
                                    <option value="{{ $urgencia->id }}">{{ $urgencia->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.urgencia_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-[1fr_220px]">
                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Asunto</label>
                            <input type="text" wire:model="form.asunto"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: No imprime, acceso bloqueado, equipo lento...">
                            @error('form.asunto') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">Impacto</label>
                            <select wire:model="form.impacto_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin impacto</option>
                                @foreach ($impactos as $impacto)
                                    <option value="{{ $impacto->id }}">{{ $impacto->nombre }}</option>
                                @endforeach
                            </select>
                            @error('form.impacto_id') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-black text-slate-700">Descripción</label>
                        <textarea rows="5" wire:model="form.descripcion"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            placeholder="Describe el problema o solicitud..."></textarea>
                        @error('form.descripcion') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="cancelar"
                            class="inline-flex justify-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">
                            Cancelar
                        </button>

                        @if ($form->id)
                            @can('tickets.editar')
                                <button type="submit"
                                    class="inline-flex justify-center rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-sm transition hover:bg-slate-800">
                                    Guardar cambios
                                </button>
                            @endcan
                        @else
                            @can('tickets.crear')
                                <button type="submit"
                                    class="inline-flex justify-center rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-sm transition hover:bg-slate-800">
                                    Guardar ticket
                                </button>
                            @endcan
                        @endif
                    </div>
                </form>
            </section>
        @endif

        <section class="rounded-[2rem] border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5 sm:p-6">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Listado de tickets</h2>
                        <p class="mt-1 text-sm text-slate-500">Filtra por estado, prioridad, organización y fecha.</p>
                    </div>

                    <input type="search" wire:model.live="buscar"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 xl:w-96"
                        placeholder="Buscar por código, asunto, solicitante...">
                </div>
            </div>

            <div class="border-b border-slate-100 bg-slate-50/70 p-5 sm:p-6">
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">Estado</label>
                        <select wire:model.live="filtroEstadoId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todos</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">Prioridad</label>
                        <select wire:model.live="filtroPrioridadId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>
                            @foreach ($prioridades as $prioridad)
                                <option value="{{ $prioridad->id }}">{{ $prioridad->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">Organización</label>
                        <select wire:model.live="filtroOrganizacionId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>
                            @foreach ($organizaciones as $organizacion)
                                <option value="{{ $organizacion->id }}">{{ $organizacion->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">Desde</label>
                        <input type="date" wire:model.live="filtroFechaDesde"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">Hasta</label>
                        <input type="date" wire:model.live="filtroFechaHasta"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="button" wire:click="limpiarFiltros"
                        class="inline-flex justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-700 transition hover:bg-slate-100">
                        Limpiar filtros
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-white">
                        <tr class="text-left text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            <th class="px-5 py-4">Código</th>
                            <th class="px-5 py-4">Solicitud</th>
                            <th class="px-5 py-4">Solicitante</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4">Prioridad</th>
                            <th class="px-5 py-4">Fecha</th>
                            <th class="px-5 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($tickets as $ticket)
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-4 align-top">
                                    <p class="font-black text-slate-950">{{ $ticket->codigo }}</p>
                                    <p class="mt-1 max-w-[220px] truncate text-xs font-semibold text-slate-500">
                                        {{ $ticket->organizacion?->nombre ?: 'Sin organización' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <p class="max-w-md font-black text-slate-900">{{ $ticket->asunto }}</p>
                                    <p class="mt-1 max-w-md truncate text-xs text-slate-500">{{ $ticket->descripcion }}</p>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <p class="font-semibold text-slate-800">
                                        {{ $ticket->solicitante?->nombres }} {{ $ticket->solicitante?->apellidos }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Doc.: {{ $ticket->solicitante?->numero_documento ?: 'Sin documento' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700">
                                        {{ $ticket->estado?->nombre ?: 'Sin estado' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-black text-blue-700">
                                        {{ $ticket->prioridad?->nombre ?: 'Sin prioridad' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 align-top text-xs font-semibold text-slate-500">
                                    {{ $ticket->fecha_apertura?->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-5 py-4 text-right align-top">
                                    <div class="flex justify-end gap-2">
                                        @can('tickets.ver')
                                            <a href="{{ route('admin.tickets.show', $ticket) }}"
                                                class="rounded-2xl border border-slate-200 bg-white px-3 py-2 text-xs font-black text-slate-700 transition hover:bg-slate-100">
                                                Ver
                                            </a>
                                        @endcan

                                        @can('tickets.editar')
                                            <button type="button" wire:click="editar({{ $ticket->id }})"
                                                class="rounded-2xl bg-slate-950 px-3 py-2 text-xs font-black text-white transition hover:bg-slate-800">
                                                Editar
                                            </button>
                                        @endcan

                                        @can('tickets.eliminar')
                                            <button type="button" wire:click="eliminar({{ $ticket->id }})"
                                                wire:confirm="¿Eliminar este ticket?"
                                                class="rounded-2xl bg-red-600 px-3 py-2 text-xs font-black text-white transition hover:bg-red-500">
                                                Eliminar
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center">
                                    <div class="mx-auto max-w-md rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8">
                                        <p class="text-lg font-black text-slate-800">Sin resultados</p>
                                        <p class="mt-2 text-sm text-slate-500">No hay tickets registrados con los filtros actuales.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                {{ $tickets->links() }}
            </div>
        </section>
    </div>
</div>
