<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Mesa de ayuda
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Integrantes de equipos
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Asigna usuarios a los equipos de soporte y define quiénes son líderes.
                    </p>
                </div>

                @can('equipos_soporte.asignar_usuarios')
                    <button
                        type="button"
                        wire:click="crear"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                    >
                        Nuevo integrante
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
                        {{ $form->id ? 'Editar integrante' : 'Nuevo integrante' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar integrante del equipo' : 'Agregar integrante al equipo' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="equipo_soporte_id" class="mb-2 block text-sm font-bold text-slate-700">
                                Equipo de soporte
                            </label>

                            <select
                                id="equipo_soporte_id"
                                wire:model="form.equipo_soporte_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >
                                <option value="">Seleccione un equipo</option>

                                @foreach ($equiposSoporte as $equipoSoporte)
                                    <option value="{{ $equipoSoporte->id }}">
                                        {{ $equipoSoporte->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('form.equipo_soporte_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="usuario_id" class="mb-2 block text-sm font-bold text-slate-700">
                                Usuario
                            </label>

                            <select
                                id="usuario_id"
                                wire:model="form.usuario_id"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            >
                                <option value="">Seleccione un usuario</option>

                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}">
                                        {{ $usuario->nombre_usuario }}
                                        @if ($usuario->persona)
                                            - {{ $usuario->persona->nombres }} {{ $usuario->persona->apellidos }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('form.usuario_id')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                            <input
                                type="checkbox"
                                wire:model="form.es_lider"
                                class="h-4 w-4 rounded border-slate-300"
                            >

                            Es líder del equipo
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                            <input
                                type="checkbox"
                                wire:model="form.es_activo"
                                class="h-4 w-4 rounded border-slate-300"
                            >

                            Integrante activo
                        </label>
                    </div>

                    @error('form.es_lider')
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
                            @can('equipos_soporte.asignar_usuarios')
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                            >
                                Guardar
                            </button>
                            @endcan
                        @else
                            @can('equipos_soporte.asignar_usuarios')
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
                        Usuarios asignados a equipos de soporte.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-96"
                    placeholder="Buscar por equipo, usuario, persona u organización..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Equipo</th>
                            <th class="py-3 pr-4">Usuario</th>
                            <th class="py-3 pr-4">Organización</th>
                            <th class="py-3 pr-4">Rol en equipo</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($equipoUsuarios as $equipoUsuario)
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $equipoUsuario->equipoSoporte?->nombre ?: 'Sin equipo' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $equipoUsuario->usuario?->nombre_usuario ?: 'Sin usuario' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $equipoUsuario->usuario?->persona?->nombres }}
                                        {{ $equipoUsuario->usuario?->persona?->apellidos }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $equipoUsuario->equipoSoporte?->organizacion?->nombre ?: 'Sin organización' }}
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($equipoUsuario->es_lider)
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                            Líder
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                            Integrante
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($equipoUsuario->es_activo)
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
                                        @can('equipos_soporte.asignar_usuarios')
                                            <button
                                                type="button"
                                                wire:click="editar({{ $equipoUsuario->id }})"
                                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                            >
                                                Editar
                                            </button>
                                        @endcan

                                        @can('equipos_soporte.asignar_usuarios')
                                            <button
                                                type="button"
                                                wire:click="eliminar({{ $equipoUsuario->id }})"
                                                wire:confirm="¿Eliminar este integrante del equipo?"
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
                                    No hay integrantes asignados a equipos.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $equipoUsuarios->links() }}
            </div>
        </section>
    </div>
</div>
