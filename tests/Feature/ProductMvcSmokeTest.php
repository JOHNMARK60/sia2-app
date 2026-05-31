<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductMvcSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_displays_products_from_the_database(): void
    {
        $this->assertTrue(Schema::hasColumns('products', ['name', 'quantity', 'price']));

        Product::create([
            'name' => 'Wireless Keyboard',
            'quantity' => 12,
            'price' => 1250.50,
        ]);

        Product::create([
            'name' => 'USB-C Hub',
            'quantity' => 7,
            'price' => 899.00,
        ]);

        $response = $this->get('/products');

        $response
            ->assertOk()
            ->assertSee('Products')
            ->assertSee('Wireless Keyboard')
            ->assertSee('USB-C Hub')
            ->assertSee('PHP 1,250.50')
            ->assertSee('PHP 899.00');
    }
}
