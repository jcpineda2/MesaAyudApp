<div class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-8 text-center">
            <p class="text-sm font-black uppercase tracking-[0.25em] text-blue-600">
                Mesa de ayuda
            </p>

            <h1 class="mt-3 text-3xl font-black text-slate-950">
                Iniciar sesión
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Accede al panel administrativo del sistema.
            </p>
        </div>

        <form wire:submit="ingresar" class="space-y-5">
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Usuario
                </label>

                <input
                    type="text"
                    wire:model="nombre_usuario"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                    placeholder="Nombre de usuario"
                    autofocus
                >

                @error('nombre_usuario')
                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Contraseña
                </label>

                <input
                    type="password"
                    wire:model="password"
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                    placeholder="Contraseña"
                >

                @error('password')
                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-3 text-sm font-semibold text-slate-600">
                <input
                    type="checkbox"
                    wire:model="remember"
                    class="h-4 w-4 rounded border-slate-300"
                >

                Recordar sesión
            </label>

            <button
                type="submit"
                class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800"
            >
                Ingresar
            </button>
        </form>
    </div>
</div>
