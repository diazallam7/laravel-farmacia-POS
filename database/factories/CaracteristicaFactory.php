<?php

namespace Database\Factories;

use App\Models\Caracteristica;
use Illuminate\Database\Eloquent\Factories\Factory;

class CaracteristicaFactory extends Factory
{
    protected $model = Caracteristica::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->word() . ' ' . fake()->randomElement(['XS','S','M','L','XL']),
            'descripcion' => fake()->sentence(6),
            'estado' => 1,
        ];
    }
}
