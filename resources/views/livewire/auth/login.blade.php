<div class="relative min-h-screen overflow-hidden bg-slate-950 px-4 py-10 text-white sm:px-6 lg:px-8">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(37,99,235,0.35),transparent_35%),radial-gradient(circle_at_bottom_right,rgba(15,23,42,0.7),transparent_40%)]"></div>
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-400/70 to-transparent"></div>

    <div class="relative mx-auto flex min-h-[calc(100vh-5rem)] max-w-6xl items-center">
        <div class="grid w-full gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <section class="hidden lg:block">
                <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-blue-100 backdrop-blur">
                    Mesa de ayuda institucional
                </div>

                <h1 class="mt-6 max-w-2xl text-5xl font-black leading-tight tracking-tight text-white">
                    Gestión clara de tickets, equipos y soporte técnico.
                </h1>

                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300">
                    Centraliza solicitudes, asignaciones, comentarios y archivos en un panel administrativo simple y ordenado.
                </p>

                <div class="mt-8 grid max-w-2xl gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <p class="text-2xl font-black text-white">24/7</p>
                        <p class="mt-1 text-xs font-semibold text-slate-300">Seguimiento disponible</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <p class="text-2xl font-black text-white">Roles</p>
                        <p class="mt-1 text-xs font-semibold text-slate-300">Acceso controlado</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <p class="text-2xl font-black text-white">Tickets</p>
                        <p class="mt-1 text-xs font-semibold text-slate-300">Historial completo</p>
                    </div>
                </div>
            </section>

            <section class="mx-auto w-full max-w-md">
                <div class="rounded-[2rem] border border-white/10 bg-white p-6 text-slate-900 shadow-2xl shadow-blue-950/40 sm:p-8">
                    <div class="mb-8 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-3xl bg-slate-950 text-sm font-black text-white shadow-lg shadow-slate-950/20">
                            MA
                        </div>

                        <p class="mt-5 text-xs font-black uppercase tracking-[0.25em] text-blue-600">
                            Mesa de ayuda
                        </p>

                        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                            Iniciar sesión
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Accede al panel administrativo del sistema.
                        </p>
                    </div>

                    <form wire:submit="ingresar" class="space-y-5">
                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">
                                Usuario
                            </label>

                            <input
                                type="text"
                                wire:model="nombre_usuario"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                placeholder="Nombre de usuario"
                                autocomplete="username"
                                autofocus
                            >

                            @error('nombre_usuario')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-black text-slate-700">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                wire:model="password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                placeholder="Contraseña"
                                autocomplete="current-password"
                            >

                            @error('password')
                                <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-950 px-4 py-3 text-sm font-black text-white shadow-lg shadow-slate-950/20 transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-70"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove>Ingresar</span>
                            <span wire:loading>Verificando...</span>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
