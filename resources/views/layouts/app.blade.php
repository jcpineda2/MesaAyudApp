<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') | Mesa de Ayuda
        @else
            Mesa de Ayuda
        @endif
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen">
        <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <a href="{{ url('/') }}" class="flex flex-col">
                    <span class="text-xs font-black uppercase tracking-[0.3em] text-blue-600">
                        Helpdesk
                    </span>

                    <span class="text-xl font-black text-slate-950">
                        Mesa de Ayuda
                    </span>
                </a>
                <nav class="flex flex-wrap items-center gap-2">
                    @if (Route::has('tickets.index'))
                        <a href="{{ route('tickets.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-bold transition
                                {{ request()->routeIs('tickets.*')
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            Tickets
                        </a>
                    @endif

                    @if (Route::has('usuarios.index'))
                        <a href="{{ route('usuarios.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-bold transition
                                {{ request()->routeIs('usuarios.*')
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            Usuarios
                        </a>
                    @endif

                    @if (Route::has('roles.index'))
                        <a href="{{ route('roles.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-bold transition
                                {{ request()->routeIs('roles.*')
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            Roles
                        </a>
                    @endif

                    @if (Route::has('equipos-soporte.index'))
                        <a href="{{ route('equipos-soporte.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-bold transition
                                {{ request()->routeIs('equipos-soporte.*')
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            Equipos
                        </a>
                    @endif

                    @auth
                        <div class="ml-0 flex items-center gap-2 sm:ml-3">
                            <span
                                class="hidden rounded-xl bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-600 sm:inline-flex">
                                {{ auth()->user()->nombre_usuario ?? auth()->user()->email }}
                            </span>

                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                        class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                        Salir
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-slate-800">
                                Iniciar sesión
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            @if (session('success'))
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div
                        class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-700">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-bold text-red-700">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-black">
                            Hay errores en el formulario.
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif


            {{ $slot }}

        </main>

        <footer class="mt-10 border-t border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-slate-500 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <p>
                    &copy; {{ date('Y') }} Mesa de Ayuda.
                </p>

                <p>
                    Sistema básico de gestión de tickets.
                </p>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
