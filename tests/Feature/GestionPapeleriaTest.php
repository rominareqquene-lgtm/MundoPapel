<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionPapeleriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_panel_muestra_los_totales_guardados(): void
    {
        $categoria = Categoria::create([
            'nombre' => 'Esferos',
            'descripcion' => 'Bolígrafos',
        ]);

        Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Esfero azul',
            'descripcion' => 'Tinta azul',
            'precio' => 0.50,
            'stock' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Total de productos')
            ->assertSee('Esfero azul');
    }

    public function test_registra_edita_busca_y_elimina_un_producto(): void
    {
        $categoria = Categoria::create(['nombre' => 'Cuadernos']);

        $this->post('/productos', [
            'nombre' => 'Cuaderno universitario',
            'descripcion' => '100 hojas rayadas',
            'categoria_id' => $categoria->id,
            'precio' => 2.50,
            'stock' => 12,
        ])->assertRedirect(route('productos.index'));

        $producto = Producto::where('nombre', 'Cuaderno universitario')->first();
        $this->assertNotNull($producto);

        $this->get('/productos?buscar=universitario&categoria='.$categoria->id)
            ->assertOk()
            ->assertSee('Cuaderno universitario');

        $this->put('/productos/'.$producto->id, [
            'nombre' => 'Cuaderno profesional',
            'descripcion' => '200 hojas',
            'categoria_id' => $categoria->id,
            'precio' => 4,
            'stock' => 0,
        ])->assertRedirect(route('productos.index'));

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Cuaderno profesional',
            'stock' => 0,
        ]);

        $this->delete('/productos/'.$producto->id)
            ->assertRedirect(route('productos.index'));

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_rechaza_precio_y_cantidad_negativos(): void
    {
        $categoria = Categoria::create(['nombre' => 'Lápices']);

        $this->from('/productos/create')->post('/productos', [
            'nombre' => '',
            'descripcion' => '',
            'categoria_id' => '',
            'precio' => -3,
            'stock' => -1,
        ])->assertRedirect('/productos/create')
            ->assertSessionHasErrors([
                'nombre',
                'descripcion',
                'categoria_id',
                'precio',
                'stock',
            ]);

        $this->assertDatabaseCount('productos', 0);
    }

    public function test_no_elimina_una_categoria_con_productos(): void
    {
        $categoria = Categoria::create(['nombre' => 'Reglas']);

        Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Regla de 30 cm',
            'descripcion' => 'Plástico',
            'precio' => 0.80,
            'stock' => 4,
        ]);

        $this->delete('/categorias/'.$categoria->id)
            ->assertRedirect(route('categorias.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categorias', ['id' => $categoria->id]);

        Producto::query()->delete();

        $this->delete('/categorias/'.$categoria->id)
            ->assertRedirect(route('categorias.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }
}
