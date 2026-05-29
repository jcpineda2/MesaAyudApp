<div class="min-h-screen bg-slate-100 px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        <header class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-blue-600">
                        Estructura base
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Organizaciones
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Administra las empresas, instituciones o entidades que usarán el sistema.
                    </p>
                </div>

                <button
                    type="button"
                    wire:click="crear"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                >
                    Nueva organización
                </button>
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
                        {{ $form->id ? 'Editar organización' : 'Nueva organización' }}
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        {{ $form->id ? 'Modificar organización' : 'Registrar organización' }}
                    </h2>
                </div>

                <form wire:submit="guardar" class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="nombre" class="mb-2 block text-sm font-bold text-slate-700">
                                Nombre
                            </label>

                            <input
                                id="nombre"
                                type="text"
                                wire:model="form.nombre"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: Ministerio, Empresa XYZ, Municipalidad..."
                            >

                            @error('form.nombre')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="razon_social" class="mb-2 block text-sm font-bold text-slate-700">
                                Razón social
                            </label>

                            <input
                                id="razon_social"
                                type="text"
                                wire:model="form.razon_social"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Razón social"
                            >

                            @error('form.razon_social')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label for="ruc" class="mb-2 block text-sm font-bold text-slate-700">
                                RUC
                            </label>

                            <input
                                id="ruc"
                                type="text"
                                wire:model="form.ruc"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: 80000000-0"
                            >

                            @error('form.ruc')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                wire:model="form.email"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="contacto@organizacion.com"
                            >

                            @error('form.email')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="telefono" class="mb-2 block text-sm font-bold text-slate-700">
                                Teléfono
                            </label>

                            <input
                                id="telefono"
                                type="text"
                                wire:model="form.telefono"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Ej: 021 000 000"
                            >

                            @error('form.telefono')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="sitio_web" class="mb-2 block text-sm font-bold text-slate-700">
                                Sitio web
                            </label>

                            <input
                                id="sitio_web"
                                type="text"
                                wire:model="form.sitio_web"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="https://..."
                            >

                            @error('form.sitio_web')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="direccion" class="mb-2 block text-sm font-bold text-slate-700">
                                Dirección
                            </label>

                            <input
                                id="direccion"
                                type="text"
                                wire:model="form.direccion"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                placeholder="Dirección de la organización"
                            >

                            @error('form.direccion')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                        <input
                            type="checkbox"
                            wire:model="form.es_activa"
                            class="h-4 w-4 rounded border-slate-300"
                        >

                        Organización activa
                    </label>

                    @error('form.es_activa')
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

                        <button
                            type="submit"
                            class="inline-flex justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
                        >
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
                        Organizaciones registradas en el sistema.
                    </p>
                </div>

                <input
                    type="search"
                    wire:model.live="buscar"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 md:w-96"
                    placeholder="Buscar por nombre, razón social, RUC o email..."
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                            <th class="py-3 pr-4">Organización</th>
                            <th class="py-3 pr-4">RUC</th>
                            <th class="py-3 pr-4">Contacto</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($organizaciones as $organizacion)
                            <tr>
                                <td class="py-4 pr-4">
                                    <p class="font-bold text-slate-900">
                                        {{ $organizacion->nombre }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $organizacion->razon_social ?: 'Sin razón social' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $organizacion->ruc ?: 'Sin RUC' }}
                                </td>

                                <td class="py-4 pr-4">
                                    <p class="font-semibold text-slate-700">
                                        {{ $organizacion->email ?: 'Sin email' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $organizacion->telefono ?: 'Sin teléfono' }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4">
                                    @if ($organizacion->es_activa)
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
                                        <button
                                            type="button"
                                            wire:click="editar({{ $organizacion->id }})"
                                            class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800"
                                        >
                                            Editar
                                        </button>

                                        <button
                                            type="button"
                                            wire:click="eliminar({{ $organizacion->id }})"
                                            wire:confirm="¿Eliminar esta organización?"
                                            class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-500"
                                        >
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-500">
                                    No hay organizaciones registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $organizaciones->links() }}
            </div>
        </section>
    </div>
</div>
