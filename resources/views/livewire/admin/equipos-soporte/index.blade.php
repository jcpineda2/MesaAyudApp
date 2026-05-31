<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Mesa de ayuda
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Equipos de soporte
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Administra los equipos responsables de atender tickets.
                    </p>
                </div>

                @can('equipos_soporte.crear')
                    <button
                        type="button"
                        wire:click="crear"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Nuevo equipo
                    </button>
                @endcan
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
                        {{ $form->id ? 'Editar equipo' : 'Nuevo equipo' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar equipo de soporte' : 'Registrar equipo de soporte' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="organizacion_id" class="mb-2 block text-sm font-bold text-slate-700">
                                Organización
                            </label>

                            <select
                                id="organizacion_id"
                                wire:model.live="form.organizacion_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >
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

                        <div>
                            <label for="departamento_id" class="mb-2 block text-sm font-bold text-slate-700">
                                Departamento responsable
                            </label>

                            <select
                                id="departamento_id"
                                wire:model="form.departamento_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >
                                <option value="">Sin departamento específico</option>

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
                    </div>

                    <div>
                        <label for="nombre" class="mb-2 block text-sm font-bold text-slate-700">
                            Nombre del equipo
                        </label>

                        <input
                            id="nombre"
                            type="text"
                            wire:model="form.nombre"
                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            placeholder="Ej: Mesa de Ayuda, Infraestructura, Soporte Técnico..."
                        >

                        @error('form.nombre')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="descripcion" class="mb-2 block text-sm font-bold text-slate-700">
                            Descripción
                        </label>

                        <textarea
                            id="descripcion"
                            rows="4"
                            wire:model="form.descripcion"
                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            placeholder="Descripción breve del equipo"
                        ></textarea>

                        @error('form.descripcion')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                        <input
                            type="checkbox"
                            wire:model="form.es_activo"
                            class="h-4 w-4 rounded border-slate-300"
                        >

                        Equipo activo
                    </label>

                    @error('form.es_activo')
                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            wire:click="cancelar"
                            class="inline-flex justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                        >
                            Cancelar
                        </button>

                        @if ($form->id ?? false)
                            @can('equipos_soporte.editar')
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                            >
                                Guardar
                            </button>
                            @endcan
                        @else
                            @can('equipos_soporte.crear')
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                            >
                                Guardar
                            </button>
                            @endcan
                        @endif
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
                        Equipos de soporte registrados.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-96"
                    placeholder="Buscar por equipo, organización o departamento..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Equipo</th>
                            <th class="py-3 pr-4">Organización</th>
                            <th class="py-3 pr-4">Departamento</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($equiposSoporte as $equipoSoporte)
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $equipoSoporte->nombre }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $equipoSoporte->descripcion ?: 'Sin descripción' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $equipoSoporte->organizacion?->nombre ?: 'Sin organización' }}
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $equipoSoporte->departamento?->nombre ?: 'Sin departamento' }}
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($equipoSoporte->es_activo)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Activo
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can('equipos_soporte.editar')
                                            <button
                                                type="button"
                                                wire:click="editar({{ $equipoSoporte->id }})"
                                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                            >
                                                Editar
                                            </button>
                                        @endcan

                                        @can('equipos_soporte.eliminar')
                                            <button
                                                type="button"
                                                wire:click="eliminar({{ $equipoSoporte->id }})"
                                                wire:confirm="¿Eliminar este equipo de soporte?"
                                                class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                            >
                                                Eliminar
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-500">
                                    No hay equipos de soporte registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $equiposSoporte->links() }}
            </div>
        </section>
    </div>
</div>
