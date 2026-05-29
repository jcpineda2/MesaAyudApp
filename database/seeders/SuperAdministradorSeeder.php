<?php

namespace Database\Seeders;

use App\Models\Organizacion;
use App\Models\Persona;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class SuperAdministradorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $numeroDocumento = env('SUPER_ADMIN_DOCUMENTO');
        $nombres = env('SUPER_ADMIN_NOMBRES');
        $apellidos = env('SUPER_ADMIN_APELLIDOS');
        $email = env('SUPER_ADMIN_EMAIL');
        $username = env('SUPER_ADMIN_USERNAME');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (blank($numeroDocumento)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_DOCUMENTO en el archivo .env.');
        }

        if (blank($nombres)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_NOMBRES en el archivo .env.');
        }

        if (blank($apellidos)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_APELLIDOS en el archivo .env.');
        }

        if (blank($email)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_EMAIL en el archivo .env.');
        }

        if (blank($username)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_USERNAME en el archivo .env.');
        }

        if (blank($password)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_PASSWORD en el archivo .env.');
        }

        DB::transaction(function () use (
            $numeroDocumento,
            $nombres,
            $apellidos,
            $email,
            $username,
            $password
        ) {
            $organizacion = Organizacion::query()->updateOrCreate(
                [
                    'email' => 'organizacion@test.com',
                ],
                [
                    'nombre' => 'Organización',
                    'telefono' => '096515133',
                    'es_activa' => true,
                ]
            );

            $rolSuperAdministrador = Rol::query()
                ->where('nombre_rol', 'Super Administrador')
                ->where('es_activo', true)
                ->firstOrFail();

            $persona = Persona::query()
                ->where('numero_documento', $numeroDocumento)
                ->first();

            if (! $persona) {
                $persona = new Persona();
            }

            $persona->forceFill([
                'organizacion_id' => $organizacion->id,
                'numero_documento' => (string) $numeroDocumento,
                'nombres' => (string) $nombres,
                'apellidos' => (string) $apellidos,
                'email' => strtolower((string) $email),
                'telefono' => null,
                'departamento_id' => null,
                'cargo_id' => null,
                'es_activo' => true,
            ]);

            $persona->save();

            $usuario = Usuario::query()
                ->where('persona_id', $persona->id)
                ->orWhere('email', strtolower((string) $email))
                ->orWhere('nombre_usuario', (string) $username)
                ->first();

            if (! $usuario) {
                $usuario = new Usuario();
            }

            $datosUsuario = [
                'persona_id' => $persona->id,
                'nombre_usuario' => (string) $username,
                'email' => strtolower((string) $email),
                'password' => Hash::make((string) $password),
            ];

            if (Schema::hasColumn('usuarios', 'es_activo')) {
                $datosUsuario['es_activo'] = true;
            }

            $usuario->forceFill($datosUsuario);

            $usuario->save();

            $usuario->roles()->syncWithoutDetaching([
                $rolSuperAdministrador->id,
            ]);
        });
    }
}
