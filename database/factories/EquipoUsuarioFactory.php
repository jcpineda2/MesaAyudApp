<?php

namespace Database\Factories;

use App\Models\EquipoSoporte;
use App\Models\EquipoUsuario;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EquipoUsuario>
 */
class EquipoUsuarioFactory extends Factory
{
    protected $model = EquipoUsuario::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'equipo_soporte_id' => EquipoSoporte::factory(),
            'usuario_id' => Usuario::factory(),
            'es_lider' => false,
            'es_activo' => true,
        ];
    }

    public function lider(): static
    {
        return $this->state(fn (array $attributes) => [
            'es_lider' => true,
        ]);
    }
}
