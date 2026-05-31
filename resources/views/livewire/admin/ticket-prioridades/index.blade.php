<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Catálogos
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Prioridades de ticket
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Administra los niveles de prioridad utilizados para clasificar tickets.
                    </p>
                </div>

                @can('catalogos.crear')
                    <button
                        type="button"
                        wire:click="crear"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Nueva prioridad
                    </button>
                @endcan
            </div>
        </header>

        @if (session('mensaje'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
                {{ session('mensaje') }}
            </div>
        @endif

        @if ($mostrarFormulario)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        {{ $form->id ? 'Editar prioridad' : 'Nueva prioridad' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar prioridad' : 'Registrar prioridad' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-4">
                        <div>
                            <label for="codigo" class="mb-2 block text-sm font-bold text-slate-700">
                                Código
                            </label>

                            <input
                                id="codigo"
                                type="text"
                                wire:model="form.codigo"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: ALTA"
                            >

                            @error('form.codigo')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nombre" class="mb-2 block text-sm font-bold text-slate-700">
                                Nombre
                            </label>

                            <input
                                id="nombre"
                                type="text"
                                wire:model="form.nombre"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: Alta"
                            >

                            @error('form.nombre')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nivel" class="mb-2 block text-sm font-bold text-slate-700">
                                Nivel
                            </label>

                            <input
                                id="nivel"
                                type="number"
                                min="1"
                                max="10"
                                wire:model="form.nivel"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >

                            @error('form.nivel')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="color" class="mb-2 block text-sm font-bold text-slate-700">
                                Color
                            </label>

                            <input
                                id="color"
                                type="text"
                                wire:model="form.color"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: red"
                            >

                            @error('form.color')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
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
                            placeholder="Descripción breve de la prioridad"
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

                        Prioridad activa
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
                            @can('catalogos.editar')
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                            >
                                Guardar
                            </button>
                            @endcan
                        @else
                            @can('catalogos.crear')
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
                        Prioridades registradas en el sistema.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-80"
                    placeholder="Buscar por código, nombre o color..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Nivel</th>
                            <th class="py-3 pr-4">Código</th>
                            <th class="py-3 pr-4">Nombre</th>
                            <th class="py-3 pr-4">Color</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($ticketPrioridades as $ticketPrioridad)
                            <tr>
                                <td class="py-4 pr-4 font-bold text-slate-900">
                                    {{ $ticketPrioridad->nivel }}
                                </td>

                                <td class="py-4 pr-4 font-bold text-slate-900">
                                    {{ $ticketPrioridad->codigo }}
                                </td>

                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $ticketPrioridad->nombre }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $ticketPrioridad->descripcion ?: 'Sin descripción' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                        {{ $ticketPrioridad->color ?: 'Sin color' }}
                                    </span>
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($ticketPrioridad->es_activo)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Activa
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can('catalogos.editar')
                                            <button
                                                type="button"
                                                wire:click="editar({{ $ticketPrioridad->id }})"
                                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                            >
                                                Editar
                                            </button>
                                        @endcan

                                        @can('catalogos.eliminar')
                                            <button
                                                type="button"
                                                wire:click="eliminar({{ $ticketPrioridad->id }})"
                                                wire:confirm="¿Eliminar esta prioridad?"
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
                                <td colspan="6" class="py-10 text-center text-slate-500">
                                    No hay prioridades registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $ticketPrioridades->links() }}
            </div>
        </section>
    </div>
</div>
