<?php

namespace Database\Factories;

use App\Models\Organizacion;
use App\Models\TicketCategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketCategoria>
 */
class TicketCategoriaFactory extends Factory
{
    protected $model = TicketCategoria::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizacion_id' => Organizacion::factory(),
            'categoria_padre_id' => null,
            'nombre' => fake()->unique()->words(2, true),
            'nivel' => 1,
            'es_activa' => true,
        ];
    }

    public function subcategoria(TicketCategoria $categoriaPadre): static
    {
        return $this->state(fn (array $attributes) => [
            'organizacion_id' => $categoriaPadre->organizacion_id,
            'categoria_padre_id' => $categoriaPadre->id,
            'nivel' => $categoriaPadre->nivel + 1,
        ]);
    }
}
