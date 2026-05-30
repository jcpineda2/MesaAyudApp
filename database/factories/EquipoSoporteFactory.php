<?php

namespace Database\Factories;

use App\Models\Departamento;
use App\Models\EquipoSoporte;
use App\Models\Organizacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EquipoSoporte>
 */
class EquipoSoporteFactory extends Factory
{
    protected $model = EquipoSoporte::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizacion_id' => Organizacion::factory(),
            'departamento_id' => Departamento::factory(),
            'nombre' => 'Equipo '.fake()->unique()->words(2, true),
            'descripcion' => fake()->sentence(),
            'es_activo' => true,
        ];
    }
}
