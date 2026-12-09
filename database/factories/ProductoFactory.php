<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Útiles escolares de ejemplo. El segundo valor es el nombre de la categoría.
     *
     * @var array<int, array{0: string, 1: string}>
     */
    private const CATALOGO = [
        ['Cuaderno universitario rayado', 'Cuadernos'],
        ['Cuaderno profesional cuadriculado', 'Cuadernos'],
        ['Cuaderno de dibujo', 'Cuadernos'],
        ['Lápiz grafito HB', 'Lápices'],
        ['Lápiz de color', 'Lápices'],
        ['Esfero punta fina', 'Esferos'],
        ['Esfero gel', 'Esferos'],
        ['Borrador blanco', 'Borradores'],
        ['Borrador de tinta', 'Borradores'],
        ['Carpeta de argollas', 'Carpetas'],
        ['Carpeta plástica', 'Carpetas'],
        ['Regla de 30 cm', 'Reglas'],
        ['Regla flexible', 'Reglas'],
        ['Marcador permanente', 'Marcadores'],
        ['Resaltador', 'Marcadores'],
        ['Tijeras escolares', 'Otros'],
        ['Pegamento en barra', 'Otros'],
        ['Sacapuntas', 'Otros'],
    ];

    public function definition(): array
    {
        $articulo = fake()->randomElement(self::CATALOGO);
        $categoria = $articulo[1];

        return [
            'categoria_id' => $this->categoriaId($categoria),
            'nombre' => $articulo[0].' '.fake()->unique()->numerify('###'),
            'descripcion' => fake()->randomElement([
                'Útil escolar para el uso diario en clase.',
                'Producto de papelería recomendado para estudiantes.',
                'Material escolar fácil de guardar en el estuche.',
                'Pieza básica para cuadernos, tareas y apuntes.',
            ]).' '.fake()->sentence(8),
            'precio' => match ($categoria) {
                'Cuadernos' => fake()->randomFloat(2, 1.25, 6.50),
                'Carpetas' => fake()->randomFloat(2, 1.80, 9.90),
                'Marcadores' => fake()->randomFloat(2, 0.80, 3.50),
                default => fake()->randomFloat(2, 0.25, 2.50),
            },
            'stock' => fake()->boolean(20)
                ? fake()->numberBetween(0, Producto::STOCK_BAJO)
                : fake()->numberBetween(Producto::STOCK_BAJO + 1, 60),
        ];
    }

    public function pocasExistencias(): static
    {
        return $this->state(fn () => [
            'stock' => fake()->randomElement([0, 1, 2, 3, 4, 5]),
        ]);
    }

    private function categoriaId(string $nombre): int
    {
        $id = Categoria::query()->where('nombre', $nombre)->value('id')
            ?? Categoria::query()->inRandomOrder()->value('id');

        if ($id === null) {
            $id = Categoria::factory()->create()->id;
        }

        return (int) $id;
    }
}
