<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created_without_an_explicit_price(): void
    {
        $category = Category::create(['name' => 'Computer Science']);

        $response = $this->post('/products', [
            'name' => 'nana',
            'email' => 'nana11@gmail.com',
            'category_id' => $category->id,
            'year' => 3,
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'nana',
            'email' => 'nana11@gmail.com',
            'category_id' => $category->id,
            'year' => 3,
            'price' => 0,
        ]);
    }
}
