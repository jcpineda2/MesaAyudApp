<?php

namespace Database\Factories;

use App\Models\Departamento;
use App\Models\Organizacion;
use App\Models\Sede;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Departamento>
 */
class DepartamentoFactory extends Factory
{
    protected $model = Departamento::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizacion_id' => Organizacion::factory(),
            'sede_id' => Sede::factory(),
            'departamento_padre_id' => null,
            'nombre' => fake()->unique()->words(2, true),
            'descripcion' => fake()->sentence(),
            'es_activo' => true,
        ];
    }
}
