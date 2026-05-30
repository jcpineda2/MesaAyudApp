<?php

namespace Database\Factories;

use App\Models\Cargo;
use App\Models\Organizacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cargo>
 */
class CargoFactory extends Factory
{
    protected $model = Cargo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizacion_id' => Organizacion::factory(),
            'nombre' => fake()->jobTitle(),
            'descripcion' => fake()->sentence(),
            'es_activo' => true,
        ];
    }
}
