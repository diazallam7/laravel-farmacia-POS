<?php

namespace Database\Factories;

use App\Models\Marca;
use App\Models\Caracteristica;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarcaFactory extends Factory
{
    protected $model = Marca::class;

    public function definition(): array
    {
        // Each marca requires a caracteristica (foreign key)
        return [
            'caracteristica_id' => Caracteristica::factory(),
        ];
    }
}
