<?php

namespace Database\Seeders;

use App\Models\EstadoUsuario;
use App\Models\Persona;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SuperAdministradorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizacionId = env('SUPER_ADMIN_ORGANIZACION_ID');
        $numeroDocumento = env('SUPER_ADMIN_DOCUMENTO');
        $nombres = env('SUPER_ADMIN_NOMBRES');
        $apellidos = env('SUPER_ADMIN_APELLIDOS');
        $email = env('SUPER_ADMIN_EMAIL');
        $username = env('SUPER_ADMIN_USERNAME');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (blank($organizacionId)) {
            throw new RuntimeException('Debe definir SUPER_ADMIN_ORGANIZACION_ID en el archivo .env.');
        }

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
            $organizacionId,
            $numeroDocumento,
            $nombres,
            $apellidos,
            $email,
            $username,
            $password
        ) {
            $rolSuperAdministrador = Rol::query()
                ->where('nombre', 'Super Administrador')
                ->where('es_activo', true)
                ->firstOrFail();

            $persona = Persona::query()
                ->where('numero_documento', $numeroDocumento)
                ->first();

            if (! $persona) {
                $persona = new Persona();
            }

            $persona->forceFill([
                'organizacion_id' => (int) $organizacionId,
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
                ->orWhere('username', (string) $username)
                ->first();

            if (! $usuario) {
                $usuario = new Usuario();
            }

            $usuario->forceFill([
                'persona_id' => $persona->id,
                'username' => (string) $username,
                'email' => strtolower((string) $email),
                'password_hash' => Hash::make((string) $password),
            ]);

            $usuario->save();

            $usuario->roles()->syncWithoutDetaching([
                $rolSuperAdministrador->id => [
                    'organizacion_id' => null,
                ],
            ]);
        });
    }
}
