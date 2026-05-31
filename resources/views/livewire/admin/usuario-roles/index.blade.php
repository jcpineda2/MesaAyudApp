<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Seguridad
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Roles de usuarios
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Asigna roles a los usuarios registrados en el sistema.
                    </p>
                </div>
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
                        Asignación
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        Asignar roles al usuario
                    </h2>
                </div>

                @can('usuarios.asignar_roles')
                    <form wire:submit="guardar" class="space-y-5">
                    <input type="hidden" wire:model="form.usuario_id">

                    <div>
                        <p class="mb-3 text-sm font-bold text-slate-700">
                            Roles disponibles
                        </p>

                        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($roles as $rol)
                                <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="form.roles"
                                        value="{{ $rol->id }}"
                                        class="mt-1 h-4 w-4 rounded border-slate-300"
                                    >

                                    <span>
                                        <span class="block font-bold text-slate-900">
                                            {{ $rol->nombre_rol }}
                                        </span>

                                        <span class="mt-1 block text-xs font-normal text-slate-500">
                                            {{ $rol->descripcion ?: 'Sin descripción' }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @error('form.roles')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror

                        @error('form.roles.*')
                            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            wire:click="cancelar"
                            class="inline-flex justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                        >
                            Guardar roles
                        </button>
                    </div>
                    </form>
                @endcan
            </section>
        @endif

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-950">
                        Usuarios
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Selecciona un usuario para administrar sus roles.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-96"
                    placeholder="Buscar por usuario, persona, documento o rol..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Usuario</th>
                            <th class="py-3 pr-4">Persona</th>
                            <th class="py-3 pr-4">Organización</th>
                            <th class="py-3 pr-4">Roles</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $usuario->nombre_usuario }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $usuario->email }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $usuario->persona?->nombres }} {{ $usuario->persona?->apellidos }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Doc.: {{ $usuario->persona?->numero_documento ?: 'Sin documento' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $usuario->persona?->organizacion?->nombre ?: 'Sin organización' }}
                                </td>

                                <td class="py-4 pr-4">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse ($usuario->roles as $rol)
                                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                                {{ $rol->nombre_rol }}
                                            </span>
                                        @empty
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                                Sin roles
                                            </span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can('usuarios.asignar_roles')
                                            <button
                                                type="button"
                                                wire:click="asignar({{ $usuario->id }})"
                                                class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                            >
                                                Asignar
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="quitarRoles({{ $usuario->id }})"
                                                wire:confirm="¿Quitar todos los roles de este usuario?"
                                                class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                            >
                                                Quitar roles
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-500">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $usuarios->links() }}
            </div>
        </section>
    </div>
</div>
