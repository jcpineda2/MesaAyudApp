<?php

namespace App\Providers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function (Usuario $usuario, string $ability) {
            if (! $usuario->es_activo) {
                return false;
            }

            if ($usuario->esSuperAdministrador()) {
                return true;
            }

            return null;
        });

        foreach ($this->permisosDelSistema() as $permiso) {
            Gate::define($permiso, function (Usuario $usuario) use ($permiso) {
                [$modulo, $accion] = explode('.', $permiso);

                return $usuario->tienePermiso($modulo, $accion);
            });
        }
    }

    private function permisosDelSistema(): array
    {
        return [
            'dashboard.ver',

            'tickets.ver',
            'tickets.crear',
            'tickets.editar',
            'tickets.eliminar',
            'tickets.asignar',
            'tickets.cambiar_estado',
            'tickets.cerrar',
            'tickets.reabrir',
            'tickets.cancelar',

            'comentarios.ver',
            'comentarios.crear',
            'comentarios.ver_internos',
            'comentarios.crear_internos',
            'comentarios.eliminar',

            'adjuntos.ver',
            'adjuntos.subir',
            'adjuntos.eliminar',

            'asignaciones.ver',
            'asignaciones.crear',
            'asignaciones.liberar',

            'personas.ver',
            'personas.crear',
            'personas.editar',
            'personas.eliminar',

            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',
            'usuarios.asignar_roles',

            'roles.ver',
            'roles.crear',
            'roles.editar',
            'roles.eliminar',
            'roles.asignar_permisos',

            'permisos.ver',

            'equipos_soporte.ver',
            'equipos_soporte.crear',
            'equipos_soporte.editar',
            'equipos_soporte.eliminar',
            'equipos_soporte.asignar_usuarios',

            'catalogos.ver',
            'catalogos.crear',
            'catalogos.editar',
            'catalogos.eliminar',

            'activos.ver',
            'activos.crear',
            'activos.editar',
            'activos.eliminar',

            'etiquetas.ver',
            'etiquetas.crear',
            'etiquetas.editar',
            'etiquetas.eliminar',

            'encuestas.ver',
            'encuestas.responder',

            'reportes.ver',
            'reportes.exportar',

            'auditoria.ver',
        ];
    }
}
