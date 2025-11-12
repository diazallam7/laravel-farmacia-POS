<?php

namespace Database\Factories;

use App\Models\Presentacione;
use App\Models\Caracteristica;
use Illuminate\Database\Eloquent\Factories\Factory;

class PresentacioneFactory extends Factory
{
    protected $model = Presentacione::class;

    public function definition(): array
    {
        return [
            'caracteristica_id' => Caracteristica::factory(),
        ];
    }
}
