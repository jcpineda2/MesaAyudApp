<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Mesa de Ayuda') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="flex min-h-screen">
        <x-admin.sidebar />

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Barra superior mobile --}}
            <header class="border-b border-slate-200 bg-white px-4 py-4 lg:hidden">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.25em] text-blue-600">
                        Mesa de ayuda
                    </p>

                    <h1 class="mt-1 text-xl font-black text-slate-950">
                        Helpdesk
                    </h1>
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
