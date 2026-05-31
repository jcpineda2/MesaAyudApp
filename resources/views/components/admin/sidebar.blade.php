@props([
    'mobile' => false,
])

<aside
    {{ $attributes->class([
        'flex h-full shrink-0 flex-col border-r border-slate-200 bg-white',
        'w-full shadow-2xl shadow-slate-950/20' => $mobile,
        'hidden min-h-screen w-72 lg:flex' => ! $mobile,
    ]) }}
>
    <div class="border-b border-slate-200 p-5">
        <div class="flex items-start justify-between gap-4">
            <a href="{{ route('admin.tickets.index') }}" class="group min-w-0">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-950 text-sm font-black text-white shadow-sm shadow-slate-950/15">
                    MA
                </div>

                <div class="mt-3">
                    <p class="text-[11px] font-black uppercase tracking-[0.26em] text-blue-600">
                        Mesa de ayuda
                    </p>

                    <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">
                        Helpdesk
                    </h1>

                    <p class="mt-1 text-xs font-semibold text-slate-500">
                        Panel administrativo
                    </p>
                </div>
            </a>

            @if ($mobile)
                <label
                    for="admin-sidebar-toggle"
                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-slate-900 lg:hidden"
                    aria-label="Cerrar menú"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M6 6l12 12" />
                        <path d="M18 6L6 18" />
                    </svg>
                </label>
            @endif
        </div>
    </div>

    <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-5">
        @canany(['tickets.ver', 'catalogos.ver', 'equipos_soporte.ver', 'equipos_soporte.asignar_usuarios'])
            <div class="space-y-2">
                <p class="px-4 text-[11px] font-black uppercase tracking-[0.20em] text-slate-400">
                    Mesa de ayuda
                </p>

                @can('tickets.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.tickets.index') }}"
                        :active="request()->routeIs('admin.tickets.*')"
                    >
                        Tickets
                    </x-admin.nav-link>
                @endcan

                @can('catalogos.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.ticket-categorias.index') }}"
                        :active="request()->routeIs('admin.ticket-categorias.*')"
                    >
                        Categorías
                    </x-admin.nav-link>
                @endcan

                @can('equipos_soporte.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.equipos-soporte.index') }}"
                        :active="request()->routeIs('admin.equipos-soporte.*')"
                    >
                        Equipos de soporte
                    </x-admin.nav-link>
                @endcan

                @can('equipos_soporte.asignar_usuarios')
                    <x-admin.nav-link
                        href="{{ route('admin.equipo-usuarios.index') }}"
                        :active="request()->routeIs('admin.equipo-usuarios.*')"
                    >
                        Integrantes
                    </x-admin.nav-link>
                @endcan
            </div>
        @endcanany

        @canany(['usuarios.ver', 'usuarios.asignar_roles'])
            <div class="space-y-2">
                <p class="px-4 text-[11px] font-black uppercase tracking-[0.20em] text-slate-400">
                    Seguridad
                </p>

                @can('usuarios.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.usuarios.index') }}"
                        :active="request()->routeIs('admin.usuarios.*')"
                    >
                        Usuarios
                    </x-admin.nav-link>
                @endcan

                @can('usuarios.asignar_roles')
                    <x-admin.nav-link
                        href="{{ route('admin.usuario-roles.index') }}"
                        :active="request()->routeIs('admin.usuario-roles.*')"
                    >
                        Roles de usuarios
                    </x-admin.nav-link>
                @endcan
            </div>
        @endcanany

        @canany(['catalogos.ver', 'personas.ver'])
            <div class="space-y-2">
                <p class="px-4 text-[11px] font-black uppercase tracking-[0.20em] text-slate-400">
                    Estructura base
                </p>

                @can('catalogos.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.organizaciones.index') }}"
                        :active="request()->routeIs('admin.organizaciones.*')"
                    >
                        Organizaciones
                    </x-admin.nav-link>

                    <x-admin.nav-link
                        href="{{ route('admin.sedes.index') }}"
                        :active="request()->routeIs('admin.sedes.*')"
                    >
                        Sedes
                    </x-admin.nav-link>

                    <x-admin.nav-link
                        href="{{ route('admin.departamentos.index') }}"
                        :active="request()->routeIs('admin.departamentos.*')"
                    >
                        Departamentos
                    </x-admin.nav-link>

                    <x-admin.nav-link
                        href="{{ route('admin.cargos.index') }}"
                        :active="request()->routeIs('admin.cargos.*')"
                    >
                        Cargos
                    </x-admin.nav-link>
                @endcan

                @can('personas.ver')
                    <x-admin.nav-link
                        href="{{ route('admin.personas.index') }}"
                        :active="request()->routeIs('admin.personas.*')"
                    >
                        Personas
                    </x-admin.nav-link>
                @endcan
            </div>
        @endcanany

        @can('catalogos.ver')
            <div class="space-y-2">
                <p class="px-4 text-[11px] font-black uppercase tracking-[0.20em] text-slate-400">
                    Catálogos
                </p>

                <x-admin.nav-link
                    href="{{ route('admin.ticket-tipos.index') }}"
                    :active="request()->routeIs('admin.ticket-tipos.*')"
                >
                    Tipos de ticket
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.ticket-estados.index') }}"
                    :active="request()->routeIs('admin.ticket-estados.*')"
                >
                    Estados
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.ticket-prioridades.index') }}"
                    :active="request()->routeIs('admin.ticket-prioridades.*')"
                >
                    Prioridades
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.ticket-impactos.index') }}"
                    :active="request()->routeIs('admin.ticket-impactos.*')"
                >
                    Impactos
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.ticket-urgencias.index') }}"
                    :active="request()->routeIs('admin.ticket-urgencias.*')"
                >
                    Urgencias
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.tipos-comentario.index') }}"
                    :active="request()->routeIs('admin.tipos-comentario.*')"
                >
                    Tipos de comentario
                </x-admin.nav-link>

                <x-admin.nav-link
                    href="{{ route('admin.tipos-evento-ticket.index') }}"
                    :active="request()->routeIs('admin.tipos-evento-ticket.*')"
                >
                    Tipos de evento
                </x-admin.nav-link>
            </div>
        @endcan
    </nav>

    <div class="border-t border-slate-200 p-4">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-white text-xs font-black uppercase text-slate-700 shadow-sm">
                    {{ mb_substr(auth()->user()?->nombre_usuario ?? 'U', 0, 2) }}
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-black text-slate-950">
                        {{ auth()->user()?->nombre_usuario ?? 'Usuario' }}
                    </p>

                    <p class="text-xs font-semibold text-slate-500">
                        Sesión activa
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-700 transition hover:bg-slate-100 hover:text-slate-950"
                >
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</aside>
