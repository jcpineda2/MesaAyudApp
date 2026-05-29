<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolPermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $todosLosPermisos = Permiso::query()
            ->where('es_activo', true)
            ->pluck('id')
            ->all();

        $this->asignarPermisos('Super Administrador', $todosLosPermisos);

        $this->asignarPermisosPorClave('Administrador', [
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

            'reportes.ver',
            'reportes.exportar',
        ]);

        $this->asignarPermisosPorClave('Supervisor Mesa de Ayuda', [
            'dashboard.ver',

            'tickets.ver',
            'tickets.crear',
            'tickets.editar',
            'tickets.asignar',
            'tickets.cambiar_estado',
            'tickets.cerrar',
            'tickets.reabrir',
            'tickets.cancelar',

            'comentarios.ver',
            'comentarios.crear',
            'comentarios.ver_internos',
            'comentarios.crear_internos',

            'adjuntos.ver',
            'adjuntos.subir',

            'asignaciones.ver',
            'asignaciones.crear',
            'asignaciones.liberar',

            'personas.ver',
            'personas.crear',
            'personas.editar',

            'usuarios.ver',

            'equipos_soporte.ver',
            'equipos_soporte.asignar_usuarios',

            'catalogos.ver',

            'activos.ver',

            'etiquetas.ver',
            'etiquetas.crear',
            'etiquetas.editar',

            'encuestas.ver',

            'reportes.ver',
            'reportes.exportar',
        ]);

        $this->asignarPermisosPorClave('Técnico Soporte', [
            'dashboard.ver',

            'tickets.ver',
            'tickets.crear',
            'tickets.editar',
            'tickets.cambiar_estado',
            'tickets.cerrar',
            'tickets.reabrir',

            'comentarios.ver',
            'comentarios.crear',
            'comentarios.ver_internos',
            'comentarios.crear_internos',

            'adjuntos.ver',
            'adjuntos.subir',

            'asignaciones.ver',

            'personas.ver',

            'catalogos.ver',

            'activos.ver',

            'etiquetas.ver',
        ]);

        $this->asignarPermisosPorClave('Solicitante', [
            'tickets.ver',
            'tickets.crear',

            'comentarios.ver',
            'comentarios.crear',

            'adjuntos.ver',
            'adjuntos.subir',

            'encuestas.responder',
        ]);

        $this->asignarPermisosPorClave('Auditor', [
            'dashboard.ver',

            'tickets.ver',

            'comentarios.ver',
            'comentarios.ver_internos',

            'adjuntos.ver',

            'asignaciones.ver',

            'personas.ver',
            'usuarios.ver',
            'roles.ver',
            'permisos.ver',
            'equipos_soporte.ver',
            'catalogos.ver',
            'activos.ver',
            'etiquetas.ver',
            'encuestas.ver',

            'reportes.ver',
            'reportes.exportar',

            'auditoria.ver',
        ]);
    }

    private function asignarPermisos(string $nombreRol, array $permisosIds): void
    {
        $rol = Rol::query()
            ->where('nombre_rol', $nombreRol)
            ->firstOrFail();

        $rol->permisos()->sync($permisosIds);
    }


    private function asignarPermisosPorClave(string $nombreRol, array $claves): void
    {
        $permisosIds = Permiso::query()
            ->where(function ($query) use ($claves) {
                foreach ($claves as $clave) {
                    [$modulo, $accion] = explode('.', $clave);

                    $query->orWhere(function ($subQuery) use ($modulo, $accion) {
                        $subQuery
                            ->where('modulo', $modulo)
                            ->where('accion', $accion);
                    });
                }
            })
            ->pluck('id')
            ->all();

        $this->asignarPermisos($nombreRol, $permisosIds);
    }
}
