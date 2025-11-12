<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Marca;
use App\Models\Presentacione;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $dt = fake()->optional(0.6)->dateTimeBetween('+30 days', '+2 years');
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('PRD-####')),
            'nombre' => ucfirst($name),
            'descripcion' => fake()->sentence(8),
            'fecha_vencimiento' => $dt ? $dt->format('Y-m-d') : null,
            'marca_id' => Marca::factory(),
            'presentacione_id' => Presentacione::factory(),
            'img_path' => null,
            'stock' => fake()->numberBetween(0,200),
            'estado' => 1,
        ];
    }
}
