<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Mesa de ayuda
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Tickets
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Registra, consulta y administra solicitudes de soporte.
                    </p>
                </div>

                <button type="button" wire:click="crear"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                    Nuevo ticket
                </button>
            </div>
        </header>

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

        @if ($mostrarFormulario)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        {{ $form->id ? 'Editar ticket' : 'Nuevo ticket' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar ticket' : 'Registrar ticket' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Organización
                        </label>

                        <select wire:model.live="form.organizacion_id"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Seleccione una organización</option>

                            @foreach ($organizaciones as $organizacion)
                                <option value="{{ $organizacion->id }}">
                                    {{ $organizacion->nombre }}
                                </option>
                            @endforeach
                        </select>

                        @error('form.organizacion_id')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Sede
                            </label>

                            <select wire:model="form.sede_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin sede</option>

                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}">
                                        {{ $sede->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.sede_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Departamento
                            </label>

                            <select wire:model="form.departamento_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin departamento</option>

                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">
                                        {{ $departamento->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.departamento_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Solicitante
                            </label>

                            <select wire:model="form.solicitante_persona_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione solicitante</option>

                                @foreach ($personas as $persona)
                                    <option value="{{ $persona->id }}">
                                        {{ $persona->numero_documento }} - {{ $persona->nombres }}
                                        {{ $persona->apellidos }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.solicitante_persona_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Tipo
                            </label>

                            <select wire:model="form.tipo_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione tipo</option>

                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.tipo_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Categoría
                            </label>

                            <select wire:model="form.categoria_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin categoría</option>

                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">
                                        Nivel {{ $categoria->nivel }} - {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.categoria_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Estado
                            </label>

                            <select wire:model="form.estado_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione estado</option>

                                @foreach ($estados as $estado)
                                    <option value="{{ $estado->id }}">
                                        {{ $estado->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.estado_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Prioridad
                            </label>

                            <select wire:model="form.prioridad_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Seleccione prioridad</option>

                                @foreach ($prioridades as $prioridad)
                                    <option value="{{ $prioridad->id }}">
                                        {{ $prioridad->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.prioridad_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Impacto
                            </label>

                            <select wire:model="form.impacto_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin impacto</option>

                                @foreach ($impactos as $impacto)
                                    <option value="{{ $impacto->id }}">
                                        {{ $impacto->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.impacto_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Urgencia
                            </label>

                            <select wire:model="form.urgencia_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                                <option value="">Sin urgencia</option>

                                @foreach ($urgencias as $urgencia)
                                    <option value="{{ $urgencia->id }}">
                                        {{ $urgencia->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.urgencia_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Asunto
                        </label>

                        <input type="text" wire:model="form.asunto"
                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            placeholder="Ej: No imprime la impresora del área">

                        @error('form.asunto')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Descripción
                        </label>

                        <textarea rows="5" wire:model="form.descripcion"
                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            placeholder="Describe el problema o solicitud..."></textarea>

                        @error('form.descripcion')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="cancelar"
                            class="inline-flex justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                            Cancelar
                        </button>

                        <button type="submit"
                            class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                            Guardar
                        </button>
                    </div>
                </form>
            </section>
        @endif

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-950">
                        Listado
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Tickets registrados en el sistema.
                    </p>
                </div>

                <input type="search" wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-96"
                    placeholder="Buscar por código, asunto, solicitante, estado...">
            </div>

            <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Estado
                        </label>

                        <select wire:model.live="filtroEstadoId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todos</option>

                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id }}">
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Prioridad
                        </label>

                        <select wire:model.live="filtroPrioridadId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>

                            @foreach ($prioridades as $prioridad)
                                <option value="{{ $prioridad->id }}">
                                    {{ $prioridad->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Organización
                        </label>

                        <select wire:model.live="filtroOrganizacionId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>

                            @foreach ($organizaciones as $organizacion)
                                <option value="{{ $organizacion->id }}">
                                    {{ $organizacion->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Desde
                        </label>

                        <input type="date" wire:model.live="filtroFechaDesde"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Hasta
                        </label>

                        <input type="date" wire:model.live="filtroFechaHasta"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="button" wire:click="limpiarFiltros"
                        class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                        Limpiar filtros
                    </button>
                </div>
            </div>

            <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Estado
                        </label>

                        <select wire:model.live="filtroEstadoId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todos</option>

                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id }}">
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Prioridad
                        </label>

                        <select wire:model.live="filtroPrioridadId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>

                            @foreach ($prioridades as $prioridad)
                                <option value="{{ $prioridad->id }}">
                                    {{ $prioridad->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Organización
                        </label>

                        <select wire:model.live="filtroOrganizacionId"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            <option value="">Todas</option>

                            @foreach ($organizaciones as $organizacion)
                                <option value="{{ $organizacion->id }}">
                                    {{ $organizacion->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Desde
                        </label>

                        <input type="date" wire:model.live="filtroFechaDesde"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-[0.18em] text-slate-400">
                            Hasta
                        </label>

                        <input type="date" wire:model.live="filtroFechaHasta"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="button" wire:click="limpiarFiltros"
                        class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                        Limpiar filtros
                    </button>
                </div>
            </div>
    </div>
</div>
