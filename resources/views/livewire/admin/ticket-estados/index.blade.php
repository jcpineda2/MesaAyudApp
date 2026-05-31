<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Catálogos
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Estados de ticket
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Administra los estados que podrá tener un ticket durante su ciclo de vida.
                    </p>
                </div>

                @can('catalogos.crear')
                    <button
                        type="button"
                        wire:click="crear"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Nuevo estado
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
                        {{ $form->id ? 'Editar estado' : 'Nuevo estado' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar estado de ticket' : 'Registrar estado de ticket' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label for="codigo" class="mb-2 block text-sm font-bold text-slate-700">
                                Código
                            </label>

                            <input
                                id="codigo"
                                type="text"
                                wire:model="form.codigo"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: ABIERTO"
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
                                placeholder="Ej: Abierto"
                            >

                            @error('form.nombre')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="orden" class="mb-2 block text-sm font-bold text-slate-700">
                                Orden
                            </label>

                            <input
                                id="orden"
                                type="number"
                                min="1"
                                wire:model="form.orden"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >

                            @error('form.orden')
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
                            placeholder="Descripción breve del estado"
                        ></textarea>

                        @error('form.descripcion')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                            <input
                                type="checkbox"
                                wire:model="form.es_estado_final"
                                class="h-4 w-4 rounded border-slate-300"
                            >

                            Es estado final
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                            <input
                                type="checkbox"
                                wire:model="form.es_activo"
                                class="h-4 w-4 rounded border-slate-300"
                            >

                            Estado activo
                        </label>
                    </div>

                    @error('form.es_estado_final')
                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror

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
                        Estados registrados en el sistema.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-80"
                    placeholder="Buscar por código o nombre..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Orden</th>
                            <th class="py-3 pr-4">Código</th>
                            <th class="py-3 pr-4">Nombre</th>
                            <th class="py-3 pr-4">Final</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($ticketEstados as $ticketEstado)
                            <tr>
                                <td class="py-4 pr-4 font-bold text-slate-900">
                                    {{ $ticketEstado->orden }}
                                </td>

                                <td class="py-4 pr-4 font-bold text-slate-900">
                                    {{ $ticketEstado->codigo }}
                                </td>

                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $ticketEstado->nombre }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $ticketEstado->descripcion ?: 'Sin descripción' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($ticketEstado->es_estado_final)
                                        <span class="rounded-full bg-purple-50 px-3 py-1 text-xs font-bold text-purple-700">
                                            Final
                                        </span>
                                    @else
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                            Proceso
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($ticketEstado->es_activo)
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
                                        @can('catalogos.editar')
                                            <button
                                                type="button"
                                                wire:click="editar({{ $ticketEstado->id }})"
                                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                            >
                                                Editar
                                            </button>
                                        @endcan

                                        @can('catalogos.eliminar')
                                            <button
                                                type="button"
                                                wire:click="eliminar({{ $ticketEstado->id }})"
                                                wire:confirm="¿Eliminar este estado de ticket?"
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
                                    No hay estados de ticket registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $ticketEstados->links() }}
            </div>
        </section>
    </div>
</div>
