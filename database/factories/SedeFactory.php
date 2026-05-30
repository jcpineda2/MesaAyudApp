<?php

namespace Database\Factories;

use App\Models\Organizacion;
use App\Models\Sede;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sede>
 */
class SedeFactory extends Factory
{
    protected $model = Sede::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizacion_id' => Organizacion::factory(),
            'nombre' => fake()->unique()->company().' - Sede',
            'direccion' => fake()->address(),
            'telefono' => fake()->numerify('021 ######'),
            'email' => fake()->unique()->companyEmail(),
            'es_principal' => false,
            'es_activa' => true,
        ];
    }

    public function principal(): static
    {
        return $this->state(fn (array $attributes) => [
            'es_principal' => true,
        ]);
    }
}
