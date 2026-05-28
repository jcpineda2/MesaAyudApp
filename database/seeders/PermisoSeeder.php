<?php

namespace Database\Seeders;

use App\Models\Permiso;
use Illuminate\Database\Seeder;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [

            [
                'modulo' => 'dashboard',
                'accion' => 'ver',
                'nombre' => 'Ver dashboard',
            ],

            [
                'modulo' => 'tickets',
                'accion' => 'ver',
                'nombre' => 'Ver tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'crear',
                'nombre' => 'Crear tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'editar',
                'nombre' => 'Editar tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'asignar',
                'nombre' => 'Asignar tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'cambiar_estado',
                'nombre' => 'Cambiar estado de tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'cerrar',
                'nombre' => 'Cerrar tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'reabrir',
                'nombre' => 'Reabrir tickets',
            ],
            [
                'modulo' => 'tickets',
                'accion' => 'cancelar',
                'nombre' => 'Cancelar tickets',
            ],

            [
                'modulo' => 'comentarios',
                'accion' => 'ver',
                'nombre' => 'Ver comentarios',
            ],
            [
                'modulo' => 'comentarios',
                'accion' => 'crear',
                'nombre' => 'Crear comentarios',
            ],
            [
                'modulo' => 'comentarios',
                'accion' => 'ver_internos',
                'nombre' => 'Ver comentarios internos',
            ],
            [
                'modulo' => 'comentarios',
                'accion' => 'crear_internos',
                'nombre' => 'Crear comentarios internos',
            ],
            [
                'modulo' => 'comentarios',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar comentarios',
            ],

            [
                'modulo' => 'adjuntos',
                'accion' => 'ver',
                'nombre' => 'Ver adjuntos',
            ],
            [
                'modulo' => 'adjuntos',
                'accion' => 'subir',
                'nombre' => 'Subir adjuntos',
            ],
            [
                'modulo' => 'adjuntos',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar adjuntos',
            ],
            [
                'modulo' => 'asignaciones',
                'accion' => 'ver',
                'nombre' => 'Ver asignaciones',
            ],
            [
                'modulo' => 'asignaciones',
                'accion' => 'crear',
                'nombre' => 'Crear asignaciones',
            ],
            [
                'modulo' => 'asignaciones',
                'accion' => 'liberar',
                'nombre' => 'Liberar asignaciones',
            ],

            [
                'modulo' => 'personas',
                'accion' => 'ver',
                'nombre' => 'Ver personas',
            ],
            [
                'modulo' => 'personas',
                'accion' => 'crear',
                'nombre' => 'Crear personas',
            ],
            [
                'modulo' => 'personas',
                'accion' => 'editar',
                'nombre' => 'Editar personas',
            ],
            [
                'modulo' => 'personas',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar personas',
            ],

            [
                'modulo' => 'usuarios',
                'accion' => 'ver',
                'nombre' => 'Ver usuarios',
            ],
            [
                'modulo' => 'usuarios',
                'accion' => 'crear',
                'nombre' => 'Crear usuarios',
            ],
            [
                'modulo' => 'usuarios',
                'accion' => 'editar',
                'nombre' => 'Editar usuarios',
            ],
            [
                'modulo' => 'usuarios',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar usuarios',
            ],
            [
                'modulo' => 'usuarios',
                'accion' => 'asignar_roles',
                'nombre' => 'Asignar roles a usuarios',
            ],


            [
                'modulo' => 'roles',
                'accion' => 'ver',
                'nombre' => 'Ver roles',
            ],
            [
                'modulo' => 'roles',
                'accion' => 'crear',
                'nombre' => 'Crear roles',
            ],
            [
                'modulo' => 'roles',
                'accion' => 'editar',
                'nombre' => 'Editar roles',
            ],
            [
                'modulo' => 'roles',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar roles',
            ],
            [
                'modulo' => 'roles',
                'accion' => 'asignar_permisos',
                'nombre' => 'Asignar permisos a roles',
            ],
            [
                'modulo' => 'permisos',
                'accion' => 'ver',
                'nombre' => 'Ver permisos',
            ],


            [
                'modulo' => 'equipos_soporte',
                'accion' => 'ver',
                'nombre' => 'Ver equipos de soporte',
            ],
            [
                'modulo' => 'equipos_soporte',
                'accion' => 'crear',
                'nombre' => 'Crear equipos de soporte',
            ],
            [
                'modulo' => 'equipos_soporte',
                'accion' => 'editar',
                'nombre' => 'Editar equipos de soporte',
            ],
            [
                'modulo' => 'equipos_soporte',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar equipos de soporte',
            ],
            [
                'modulo' => 'equipos_soporte',
                'accion' => 'asignar_usuarios',
                'nombre' => 'Asignar usuarios a equipos',
            ],


            [
                'modulo' => 'catalogos',
                'accion' => 'ver',
                'nombre' => 'Ver catálogos',
            ],
            [
                'modulo' => 'catalogos',
                'accion' => 'crear',
                'nombre' => 'Crear catálogos',
            ],
            [
                'modulo' => 'catalogos',
                'accion' => 'editar',
                'nombre' => 'Editar catálogos',
            ],
            [
                'modulo' => 'catalogos',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar catálogos',
            ],

            [
                'modulo' => 'activos',
                'accion' => 'ver',
                'nombre' => 'Ver activos',
            ],
            [
                'modulo' => 'activos',
                'accion' => 'crear',
                'nombre' => 'Crear activos',
            ],
            [
                'modulo' => 'activos',
                'accion' => 'editar',
                'nombre' => 'Editar activos',
            ],
            [
                'modulo' => 'activos',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar activos',
            ],

            [
                'modulo' => 'etiquetas',
                'accion' => 'ver',
                'nombre' => 'Ver etiquetas',
            ],
            [
                'modulo' => 'etiquetas',
                'accion' => 'crear',
                'nombre' => 'Crear etiquetas',
            ],
            [
                'modulo' => 'etiquetas',
                'accion' => 'editar',
                'nombre' => 'Editar etiquetas',
            ],
            [
                'modulo' => 'etiquetas',
                'accion' => 'eliminar',
                'nombre' => 'Eliminar etiquetas',
            ],

            [
                'modulo' => 'encuestas',
                'accion' => 'ver',
                'nombre' => 'Ver encuestas',
            ],
            [
                'modulo' => 'encuestas',
                'accion' => 'responder',
                'nombre' => 'Responder encuestas',
            ],
            [
                'modulo' => 'reportes',
                'accion' => 'ver',
                'nombre' => 'Ver reportes',
            ],
            [
                'modulo' => 'reportes',
                'accion' => 'exportar',
                'nombre' => 'Exportar reportes',
            ],
            [
                'modulo' => 'auditoria',
                'accion' => 'ver',
                'nombre' => 'Ver auditoría',
            ],
        ];

        foreach ($permisos as $permiso) {
            Permiso::updateOrCreate(
                [
                    'modulo' => $permiso['modulo'],
                    'accion' => $permiso['accion'],
                ],
                [
                    'nombre' => $permiso['nombre'],
                    'es_activo' => true,
                ]
            );
        }
    }
}
