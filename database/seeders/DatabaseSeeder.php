<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Carga categorías fijas y productos ficticios.
     * Las categorías van primero porque cada producto pertenece a una.
     */
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Cuadernos', 'descripcion' => 'Cuadernos universitarios, profesionales y de dibujo.'],
            ['nombre' => 'Lápices', 'descripcion' => 'Lápices de grafito y de color.'],
            ['nombre' => 'Esferos', 'descripcion' => 'Esferos de distintos colores y puntas.'],
            ['nombre' => 'Borradores', 'descripcion' => 'Borradores de nata y de tinta.'],
            ['nombre' => 'Carpetas', 'descripcion' => 'Carpetas plásticas y de argollas.'],
            ['nombre' => 'Reglas', 'descripcion' => 'Reglas rígidas y flexibles.'],
            ['nombre' => 'Marcadores', 'descripcion' => 'Marcadores permanentes y resaltadores.'],
            ['nombre' => 'Otros', 'descripcion' => 'Tijeras, pegamento, sacapuntas y demás útiles.'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }

        Producto::factory(28)->create();
        Producto::factory(8)->pocasExistencias()->create();
    }
}
