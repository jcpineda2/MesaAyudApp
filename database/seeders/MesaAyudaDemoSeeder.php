<?php

namespace Database\Seeders;

use App\Models\Cargo;
use App\Models\Departamento;
use App\Models\EquipoSoporte;
use App\Models\EquipoUsuario;
use App\Models\Organizacion;
use App\Models\Persona;
use App\Models\Rol;
use App\Models\Sede;
use App\Models\TicketCategoria;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MesaAyudaDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizacion = Organizacion::query()->first()
            ?? Organizacion::factory()->create([
                'nombre' => 'TecnoGlobal Demo S.A.',
                'email' => 'contacto@tecnoglobal-demo.local',
                'telefono' => '021 555000',
                'es_activa' => true,
            ]);

        $sedes = $this->crearSedes($organizacion);
        $departamentos = $this->crearDepartamentos($organizacion, $sedes);
        $cargos = $this->crearCargos($organizacion);
        $usuarios = $this->crearPersonasYUsuarios($organizacion, $departamentos, $cargos);

        $this->crearCategoriasTickets($organizacion);
        $this->crearEquiposSoporte($organizacion, $departamentos, $usuarios);
    }

    /**
     * @return Collection<string, Sede>
     */
    private function crearSedes(Organizacion $organizacion): Collection
    {
        return collect([
            [
                'clave' => 'central',
                'nombre' => 'Casa Matriz Asunción',
                'direccion' => 'Avda. Principal 1234, Asunción',
                'telefono' => '021 555001',
                'email' => 'central@tecnoglobal-demo.local',
                'es_principal' => true,
            ],
            [
                'clave' => 'norte',
                'nombre' => 'Sucursal Norte',
                'direccion' => 'Ruta Nacional 3 Km 15, Limpio',
                'telefono' => '021 555002',
                'email' => 'norte@tecnoglobal-demo.local',
                'es_principal' => false,
            ],
            [
                'clave' => 'este',
                'nombre' => 'Sucursal Este',
                'direccion' => 'Avda. Comercial 880, Ciudad del Este',
                'telefono' => '061 555003',
                'email' => 'este@tecnoglobal-demo.local',
                'es_principal' => false,
            ],
            [
                'clave' => 'servicios',
                'nombre' => 'Centro de Servicios',
                'direccion' => 'Parque Industrial 45, San Lorenzo',
                'telefono' => '021 555004',
                'email' => 'servicios@tecnoglobal-demo.local',
                'es_principal' => false,
            ],
        ])->mapWithKeys(function (array $sede) use ($organizacion) {
            $modelo = Sede::query()->updateOrCreate(
                ['nombre' => $sede['nombre']],
                Sede::factory()->raw([
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $sede['nombre'],
                    'direccion' => $sede['direccion'],
                    'telefono' => $sede['telefono'],
                    'email' => $sede['email'],
                    'es_principal' => $sede['es_principal'],
                    'es_activa' => true,
                ])
            );

            return [$sede['clave'] => $modelo];
        });
    }

    /**
     * @param Collection<string, Sede> $sedes
     * @return Collection<string, Departamento>
     */
    private function crearDepartamentos(Organizacion $organizacion, Collection $sedes): Collection
    {
        $direccionGeneral = $this->crearDepartamento(
            organizacion: $organizacion,
            sede: $sedes->get('central'),
            nombre: 'Dirección General',
            descripcion: 'Máxima autoridad de la organización.',
        );

        $gerenciaAdministrativa = $this->crearDepartamento(
            organizacion: $organizacion,
            sede: $sedes->get('central'),
            nombre: 'Gerencia Administrativa',
            descripcion: 'Gestión administrativa, financiera y documental.',
            padre: $direccionGeneral,
        );

        $gerenciaOperaciones = $this->crearDepartamento(
            organizacion: $organizacion,
            sede: $sedes->get('servicios'),
            nombre: 'Gerencia de Operaciones',
            descripcion: 'Coordinación de operaciones y servicios internos.',
            padre: $direccionGeneral,
        );

        $gerenciaTecnologia = $this->crearDepartamento(
            organizacion: $organizacion,
            sede: $sedes->get('central'),
            nombre: 'Gerencia de Tecnología',
            descripcion: 'Gestión tecnológica, sistemas, soporte e infraestructura.',
            padre: $direccionGeneral,
        );

        $departamentos = [
            'direccion_general' => $direccionGeneral,
            'gerencia_administrativa' => $gerenciaAdministrativa,
            'gerencia_operaciones' => $gerenciaOperaciones,
            'gerencia_tecnologia' => $gerenciaTecnologia,
            'recursos_humanos' => $this->crearDepartamento($organizacion, $sedes->get('central'), 'Recursos Humanos', 'Administración de personas y legajos.', $gerenciaAdministrativa),
            'finanzas' => $this->crearDepartamento($organizacion, $sedes->get('central'), 'Finanzas', 'Pagos, presupuesto y control financiero.', $gerenciaAdministrativa),
            'compras' => $this->crearDepartamento($organizacion, $sedes->get('central'), 'Compras y Contrataciones', 'Gestión de compras y proveedores.', $gerenciaAdministrativa),
            'soporte_ti' => $this->crearDepartamento($organizacion, $sedes->get('servicios'), 'Soporte TI', 'Mesa de ayuda y soporte técnico.', $gerenciaTecnologia),
            'infraestructura' => $this->crearDepartamento($organizacion, $sedes->get('central'), 'Infraestructura y Redes', 'Redes, servidores y comunicaciones.', $gerenciaTecnologia),
            'sistemas' => $this->crearDepartamento($organizacion, $sedes->get('central'), 'Desarrollo de Sistemas', 'Análisis, desarrollo y mantenimiento de sistemas.', $gerenciaTecnologia),
            'atencion_cliente' => $this->crearDepartamento($organizacion, $sedes->get('norte'), 'Atención al Cliente', 'Recepción y atención de solicitudes externas.', $gerenciaOperaciones),
            'logistica' => $this->crearDepartamento($organizacion, $sedes->get('este'), 'Logística', 'Control de distribución y recursos operativos.', $gerenciaOperaciones),
        ];

        return collect($departamentos);
    }

    private function crearDepartamento(
        Organizacion $organizacion,
        ?Sede $sede,
        string $nombre,
        string $descripcion,
        ?Departamento $padre = null,
    ): Departamento {
        return Departamento::query()->updateOrCreate(
            [
                'organizacion_id' => $organizacion->id,
                'nombre' => $nombre,
            ],
            Departamento::factory()->raw([
                'organizacion_id' => $organizacion->id,
                'nombre' => $nombre,
                'sede_id' => $sede?->id,
                'departamento_padre_id' => $padre?->id,
                'descripcion' => $descripcion,
                'es_activo' => true,
            ])
        );
    }

    /**
     * @return Collection<string, Cargo>
     */
    private function crearCargos(Organizacion $organizacion): Collection
    {
        return collect([
            'director_general' => ['Director General', 'Responsable máximo de la organización.'],
            'gerente' => ['Gerente de Área', 'Responsable de una gerencia o unidad.'],
            'jefe_departamento' => ['Jefe de Departamento', 'Coordina un departamento específico.'],
            'supervisor_mesa_ayuda' => ['Supervisor de Mesa de Ayuda', 'Supervisa la atención de tickets y asignaciones.'],
            'tecnico_soporte' => ['Técnico de Soporte', 'Atiende incidentes y requerimientos tecnológicos.'],
            'analista_sistemas' => ['Analista de Sistemas', 'Analiza, desarrolla y mantiene sistemas internos.'],
            'administrador_redes' => ['Administrador de Redes', 'Administra redes, conectividad y servicios de infraestructura.'],
            'asistente_administrativo' => ['Asistente Administrativo', 'Apoya tareas administrativas y documentales.'],
            'analista_financiero' => ['Analista Financiero', 'Gestiona información financiera y presupuestaria.'],
            'operador_logistico' => ['Operador Logístico', 'Apoya tareas operativas y de distribución.'],
            'recepcionista' => ['Recepcionista', 'Atiende consultas y deriva solicitudes.'],
            'auditor_interno' => ['Auditor Interno', 'Realiza controles y revisiones internas.'],
        ])->mapWithKeys(function (array $cargo, string $clave) use ($organizacion) {
            $modelo = Cargo::query()->updateOrCreate(
                [
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $cargo[0],
                ],
                Cargo::factory()->raw([
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $cargo[0],
                    'descripcion' => $cargo[1],
                    'es_activo' => true,
                ])
            );

            return [$clave => $modelo];
        });
    }

    /**
     * @param Collection<string, Departamento> $departamentos
     * @param Collection<string, Cargo> $cargos
     * @return Collection<string, Usuario>
     */
    private function crearPersonasYUsuarios(Organizacion $organizacion, Collection $departamentos, Collection $cargos): Collection
    {
        $personas = [
            ['8000001', 'Laura', 'Benítez', 'direccion_general', 'director_general', 'Administrador'],
            ['8000002', 'Mario', 'Duarte', 'gerencia_administrativa', 'gerente', 'Administrador'],
            ['8000003', 'Patricia', 'Vera', 'gerencia_tecnologia', 'gerente', 'Supervisor Mesa de Ayuda'],
            ['8000004', 'Hugo', 'Acosta', 'soporte_ti', 'supervisor_mesa_ayuda', 'Supervisor Mesa de Ayuda'],
            ['8000005', 'Camila', 'Rojas', 'soporte_ti', 'tecnico_soporte', 'Técnico Soporte'],
            ['8000006', 'Diego', 'Giménez', 'soporte_ti', 'tecnico_soporte', 'Técnico Soporte'],
            ['8000007', 'Sofía', 'Martínez', 'infraestructura', 'administrador_redes', 'Técnico Soporte'],
            ['8000008', 'Rodrigo', 'Silva', 'infraestructura', 'administrador_redes', 'Técnico Soporte'],
            ['8000009', 'Valeria', 'Torres', 'sistemas', 'analista_sistemas', 'Técnico Soporte'],
            ['8000010', 'Fernando', 'Cáceres', 'sistemas', 'analista_sistemas', 'Técnico Soporte'],
            ['8000011', 'Gabriela', 'Molina', 'recursos_humanos', 'jefe_departamento', 'Solicitante'],
            ['8000012', 'Raúl', 'Paredes', 'finanzas', 'analista_financiero', 'Solicitante'],
            ['8000013', 'Natalia', 'Sosa', 'compras', 'asistente_administrativo', 'Solicitante'],
            ['8000014', 'César', 'López', 'atencion_cliente', 'recepcionista', 'Solicitante'],
            ['8000015', 'Mónica', 'Franco', 'logistica', 'operador_logistico', 'Solicitante'],
            ['8000016', 'Andrés', 'Romero', 'recursos_humanos', 'asistente_administrativo', 'Solicitante'],
            ['8000017', 'Lucía', 'Morales', 'finanzas', 'analista_financiero', 'Solicitante'],
            ['8000018', 'Jorge', 'Pereira', 'compras', 'jefe_departamento', 'Solicitante'],
            ['8000019', 'Mariana', 'Aguilera', 'atencion_cliente', 'recepcionista', 'Solicitante'],
            ['8000020', 'Esteban', 'Núñez', 'gerencia_administrativa', 'auditor_interno', 'Auditor'],
        ];

        return collect($personas)->mapWithKeys(function (array $fila) use ($organizacion, $departamentos, $cargos) {
            [$documento, $nombres, $apellidos, $departamentoClave, $cargoClave, $rolNombre] = $fila;

            $email = Str::slug($nombres.'.'.$apellidos).'@tecnoglobal-demo.local';
            $username = Str::slug($nombres.'.'.$apellidos);

            $persona = Persona::query()->updateOrCreate(
                ['numero_documento' => $documento],
                Persona::factory()->raw([
                    'organizacion_id' => $organizacion->id,
                    'numero_documento' => $documento,
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'email' => $email,
                    'telefono' => '0988'.substr($documento, -5),
                    'departamento_id' => $departamentos->get($departamentoClave)?->id,
                    'cargo_id' => $cargos->get($cargoClave)?->id,
                    'es_activo' => true,
                ])
            );

            $usuario = Usuario::query()->updateOrCreate(
                ['persona_id' => $persona->id],
                Usuario::factory()->raw([
                    'persona_id' => $persona->id,
                    'nombre_usuario' => $username,
                    'email' => $email,
                    'password' => 'password',
                    'es_activo' => true,
                    'ultimo_acceso' => null,
                ])
            );

            $rol = Rol::query()
                ->where('nombre_rol', $rolNombre)
                ->first();

            if ($rol) {
                $usuario->roles()->syncWithoutDetaching([$rol->id]);
            }

            return [$documento => $usuario];
        });
    }

    private function crearCategoriasTickets(Organizacion $organizacion): void
    {
        $categorias = [
            'Hardware' => ['Computadoras', 'Impresoras', 'Periféricos', 'Equipos móviles'],
            'Software' => ['Sistema operativo', 'Ofimática', 'Navegadores', 'Antivirus'],
            'Redes y conectividad' => ['Internet', 'WiFi', 'VPN', 'Telefonía IP'],
            'Accesos y cuentas' => ['Correo institucional', 'Sistemas internos', 'Restablecimiento de contraseña', 'Permisos de acceso'],
            'Solicitudes de servicio' => ['Instalación de equipo', 'Alta de usuario', 'Baja de usuario', 'Asesoramiento técnico'],
        ];

        foreach ($categorias as $categoriaPrincipal => $subcategorias) {
            $padre = TicketCategoria::query()->updateOrCreate(
                [
                    'organizacion_id' => $organizacion->id,
                    'categoria_padre_id' => null,
                    'nombre' => $categoriaPrincipal,
                ],
                TicketCategoria::factory()->raw([
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $categoriaPrincipal,
                    'categoria_padre_id' => null,
                    'nivel' => 1,
                    'es_activa' => true,
                ])
            );

            foreach ($subcategorias as $subcategoria) {
                TicketCategoria::query()->updateOrCreate(
                    [
                        'organizacion_id' => $organizacion->id,
                        'categoria_padre_id' => $padre->id,
                        'nombre' => $subcategoria,
                    ],
                    TicketCategoria::factory()->subcategoria($padre)->raw([
                        'nombre' => $subcategoria,
                        'es_activa' => true,
                    ])
                );
            }
        }
    }

    /**
     * @param Collection<string, Departamento> $departamentos
     * @param Collection<string, Usuario> $usuarios
     */
    private function crearEquiposSoporte(Organizacion $organizacion, Collection $departamentos, Collection $usuarios): void
    {
        $equipos = collect([
            'mesa_ayuda_n1' => [
                'nombre' => 'Mesa de Ayuda Nivel 1',
                'departamento' => 'soporte_ti',
                'descripcion' => 'Primer punto de contacto para incidentes y requerimientos.',
                'lider' => '8000004',
                'integrantes' => ['8000005', '8000006'],
            ],
            'soporte_campo' => [
                'nombre' => 'Soporte Técnico de Campo',
                'departamento' => 'soporte_ti',
                'descripcion' => 'Atención presencial de equipos, periféricos e impresoras.',
                'lider' => '8000005',
                'integrantes' => ['8000006', '8000007'],
            ],
            'infraestructura_redes' => [
                'nombre' => 'Infraestructura y Redes',
                'departamento' => 'infraestructura',
                'descripcion' => 'Administración de red, servidores, VPN y conectividad.',
                'lider' => '8000007',
                'integrantes' => ['8000008'],
            ],
            'sistemas_internos' => [
                'nombre' => 'Sistemas Internos',
                'departamento' => 'sistemas',
                'descripcion' => 'Soporte funcional y técnico de aplicaciones internas.',
                'lider' => '8000009',
                'integrantes' => ['8000010'],
            ],
        ]);

        $equipos->each(function (array $datos) use ($organizacion, $departamentos, $usuarios) {
            $equipo = EquipoSoporte::query()->updateOrCreate(
                [
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $datos['nombre'],
                ],
                EquipoSoporte::factory()->raw([
                    'organizacion_id' => $organizacion->id,
                    'nombre' => $datos['nombre'],
                    'departamento_id' => $departamentos->get($datos['departamento'])?->id,
                    'descripcion' => $datos['descripcion'],
                    'es_activo' => true,
                ])
            );

            $lider = $usuarios->get($datos['lider']);
            if ($lider) {
                $this->crearIntegranteEquipo($equipo, $lider, true);
            }

            foreach ($datos['integrantes'] as $documentoIntegrante) {
                $usuario = $usuarios->get($documentoIntegrante);

                if ($usuario) {
                    $this->crearIntegranteEquipo($equipo, $usuario, false);
                }
            }
        });
    }

    private function crearIntegranteEquipo(EquipoSoporte $equipo, Usuario $usuario, bool $esLider): void
    {
        EquipoUsuario::query()->updateOrCreate(
            [
                'equipo_soporte_id' => $equipo->id,
                'usuario_id' => $usuario->id,
            ],
            EquipoUsuario::factory()->raw([
                'equipo_soporte_id' => $equipo->id,
                'usuario_id' => $usuario->id,
                'es_lider' => $esLider,
                'es_activo' => true,
            ])
        );
    }
}
