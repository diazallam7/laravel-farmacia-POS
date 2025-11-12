<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Caracteristica;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\Presentacione;
use App\Models\Producto;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear varias características base
        Caracteristica::factory()->count(6)->create()->each(function($car){
            // Para cada caracteristica, crear una marca, categoria y presentacion (si no existen)
            Marca::factory()->create(['caracteristica_id' => $car->id]);
            Categoria::factory()->create(['caracteristica_id' => $car->id]);
            Presentacione::factory()->create(['caracteristica_id' => $car->id]);
        });

        // Obtener marcas, categorias y presentaciones creadas
        $marcas = Marca::all();
        $categorias = Categoria::all();
        $presentaciones = Presentacione::all();

        // Crear productos — usar marcas y presentaciones ya creadas
        $marcas = Marca::all();
        $presentaciones = Presentacione::all();

        for ($i = 0; $i < 40; $i++) {
            $marca = $marcas->random();
            $pres = $presentaciones->random();
            $prod = Producto::factory()->make([
                'marca_id' => $marca->id,
                'presentacione_id' => $pres->id,
            ]);
            $prod->save();

            // Asignar entre 1 y 3 categorias al producto
            $take = rand(1, min(3, $categorias->count()));
            $cats = $categorias->random($take)->pluck('id')->toArray();
            $prod->categorias()->sync($cats);
        }
    }
}
