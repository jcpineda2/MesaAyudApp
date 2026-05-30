<?php

namespace Database\Factories;

use App\Models\Cargo;
use App\Models\Departamento;
use App\Models\Organizacion;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Persona>
 */
class PersonaFactory extends Factory
{
    protected $model = Persona::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = fake()->firstName();
        $apellido = fake()->lastName();

        return [
            'organizacion_id' => Organizacion::factory(),
            'numero_documento' => fake()->unique()->numerify('#######'),
            'nombres' => $nombre,
            'apellidos' => $apellido,
            'email' => Str::slug($nombre.'.'.$apellido).fake()->unique()->numberBetween(1, 999).'@empresa-demo.local',
            'telefono' => fake()->numerify('09########'),
            'departamento_id' => Departamento::factory(),
            'cargo_id' => Cargo::factory(),
            'es_activo' => true,
        ];
    }
}
