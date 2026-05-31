<aside class="hidden min-h-screen w-72 shrink-0 border-r border-slate-200 bg-white lg:block">
    <div class="sticky top-0 flex h-screen flex-col">
        <div class="border-b border-slate-200 p-6">
            <p class="text-xs font-black uppercase tracking-[0.25em] text-blue-600">
                Mesa de ayuda
            </p>

            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-950">
                Helpdesk
            </h1>

            <p class="mt-1 text-xs font-semibold text-slate-500">
                Panel administrativo
            </p>
        </div>

        <nav class="flex-1 space-y-8 overflow-y-auto p-4">
            @canany(['usuarios.ver', 'usuarios.asignar_roles'])
                <div class="space-y-2">
                    <p class="px-4 text-xs font-black uppercase tracking-[0.18em] text-slate-400">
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
                    <p class="px-4 text-xs font-black uppercase tracking-[0.18em] text-slate-400">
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
                    <p class="px-4 text-xs font-black uppercase tracking-[0.18em] text-slate-400">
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

            @canany(['tickets.ver', 'catalogos.ver', 'equipos_soporte.ver', 'equipos_soporte.asignar_usuarios'])
                <div class="space-y-2">
                    <p class="px-4 text-xs font-black uppercase tracking-[0.18em] text-slate-400">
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
                            Integrantes de equipos
                        </x-admin.nav-link>
                    @endcan
                </div>
            @endcanany
        </nav>

        <div class="border-t border-slate-200 p-4">
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-bold text-slate-900">
                    {{ auth()->user()?->nombre_usuario ?? 'Usuario' }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Sesión activa
                </p>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-left text-sm font-bold text-slate-700 transition hover:bg-slate-100 hover:text-slate-950"
                    >
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
