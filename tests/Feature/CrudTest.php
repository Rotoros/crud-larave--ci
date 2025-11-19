<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_page_loads_correctly()
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('Productos');
    }

    /** @test */
    public function can_create_a_product()
    {
        $response = $this->post('/products', [
            'name' => 'Producto Test'
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Producto Test'
        ]);
    }

    /** @test */
    public function can_update_a_product()
    {
        $product = Product::create(['name' => 'Antiguo Nombre']);

        $response = $this->put("/products/{$product->id}", [
            'name' => 'Nombre Actualizado'
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Nombre Actualizado'
        ]);
    }

    /** @test */
    public function can_delete_a_product()
    {
        $product = Product::create(['name' => 'Producto a eliminar']);

        $response = $this->delete("/products/{$product->id}");

        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    } 
}
