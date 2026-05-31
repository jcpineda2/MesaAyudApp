<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mesa de Ayuda') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <input id="admin-sidebar-toggle" type="checkbox" class="peer hidden">

    {{-- Overlay mobile sin JavaScript --}}
    <label
        for="admin-sidebar-toggle"
        class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm peer-checked:block lg:hidden"
        aria-label="Cerrar menú"
    ></label>

    {{-- Sidebar mobile --}}
    <div class="fixed inset-y-0 left-0 z-50 w-80 max-w-[86vw] -translate-x-full transition duration-300 peer-checked:translate-x-0 lg:hidden">
        <x-admin.sidebar mobile />
    </div>

    <div class="flex min-h-screen">
        <x-admin.sidebar />

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 px-4 py-3 shadow-sm backdrop-blur lg:hidden">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-black uppercase tracking-[0.24em] text-blue-600">
                            Mesa de ayuda
                        </p>

                        <h1 class="mt-0.5 truncate text-lg font-black text-slate-950">
                            Helpdesk
                        </h1>
                    </div>

                    <label
                        for="admin-sidebar-toggle"
                        class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50"
                        aria-label="Abrir menú"
                    >
                        <span class="sr-only">Abrir menú</span>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M4 7h16" />
                            <path d="M4 12h16" />
                            <path d="M4 17h16" />
                        </svg>
                    </label>
                </div>
            </header>

            <main class="min-w-0 flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
