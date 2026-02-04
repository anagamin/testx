<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_products_returns_successful_response(): void
    {
        $response = $this->postJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    public function test_api_products_returns_empty_list_when_no_products(): void
    {
        $response = $this->postJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 15);
    }

    public function test_api_products_returns_products_with_correct_structure(): void
    {
        $category = Category::create(['name' => 'Electronics']);
        $product = Product::create([
            'name'        => 'Test Product',
            'price'       => 99.99,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4.5,
        ]);

        $response = $this->postJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.id', $product->id)
            ->assertJsonPath('data.0.name', 'Test Product')
            ->assertJsonPath('data.0.price', '99.99')
            ->assertJsonPath('data.0.category_id', $category->id)
            ->assertJsonPath('data.0.in_stock', true)
            ->assertJsonPath('data.0.rating', 4.5);
    }

    public function test_api_products_filters_by_search_query(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'iPhone 15',
            'price'       => 999,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 5,
        ]);
        Product::create([
            'name'        => 'Samsung Galaxy',
            'price'       => 899,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);

        $response = $this->postJson('/api/products', ['q' => 'iPhone']);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('iPhone 15', $response->json('data.0.name'));
    }

    public function test_api_products_filters_by_price_range(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'Cheap',
            'price'       => 50,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 3,
        ]);
        Product::create([
            'name'        => 'Medium',
            'price'       => 150,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);
        Product::create([
            'name'        => 'Expensive',
            'price'       => 500,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 5,
        ]);

        $response = $this->postJson('/api/products', [
            'price_from' => 100,
            'price_to'   => 200,
        ]);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Medium', $response->json('data.0.name'));
    }

    public function test_api_products_filters_by_category_id(): void
    {
        $cat1 = Category::create(['name' => 'Phones']);
        $cat2 = Category::create(['name' => 'Laptops']);
        Product::create([
            'name'        => 'Phone',
            'price'       => 500,
            'category_id' => $cat1->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);
        Product::create([
            'name'        => 'Laptop',
            'price'       => 1000,
            'category_id' => $cat2->id,
            'in_stock'    => true,
            'rating'      => 5,
        ]);

        $response = $this->postJson('/api/products', ['category_id' => $cat2->id]);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Laptop', $response->json('data.0.name'));
    }

    public function test_api_products_filters_by_in_stock(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'In Stock',
            'price'       => 100,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);
        Product::create([
            'name'        => 'Out of Stock',
            'price'       => 200,
            'category_id' => $category->id,
            'in_stock'    => false,
            'rating'      => 4,
        ]);

        $response = $this->postJson('/api/products', ['in_stock' => true]);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('In Stock', $response->json('data.0.name'));
    }

    public function test_api_products_filters_by_rating_from(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'Low Rating',
            'price'       => 50,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 2.5,
        ]);
        Product::create([
            'name'        => 'High Rating',
            'price'       => 100,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4.8,
        ]);

        $response = $this->postJson('/api/products', ['rating_from' => 4]);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('High Rating', $response->json('data.0.name'));
    }

    public function test_api_products_sorts_by_price_asc(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'Expensive',
            'price'       => 300,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);
        Product::create([
            'name'        => 'Cheap',
            'price'       => 50,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);

        $response = $this->postJson('/api/products', ['sort' => 'price_asc']);

        $response->assertStatus(200);
        $this->assertEquals('Cheap', $response->json('data.0.name'));
        $this->assertEquals('Expensive', $response->json('data.1.name'));
    }

    public function test_api_products_sorts_by_price_desc(): void
    {
        $category = Category::create(['name' => 'Test']);
        Product::create([
            'name'        => 'Cheap',
            'price'       => 50,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);
        Product::create([
            'name'        => 'Expensive',
            'price'       => 300,
            'category_id' => $category->id,
            'in_stock'    => true,
            'rating'      => 4,
        ]);

        $response = $this->postJson('/api/products', ['sort' => 'price_desc']);

        $response->assertStatus(200);
        $this->assertEquals('Expensive', $response->json('data.0.name'));
        $this->assertEquals('Cheap', $response->json('data.1.name'));
    }

    public function test_api_products_validates_rating_from_between_0_and_5(): void
    {
        $response = $this->postJson('/api/products', ['rating_from' => 10]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['rating_from']);
    }

    public function test_api_products_validates_price_from_numeric(): void
    {
        $response = $this->postJson('/api/products', ['price_from' => 'invalid']);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['price_from']);
    }

    public function test_api_products_validates_category_id_integer(): void
    {
        $response = $this->postJson('/api/products', ['category_id' => 'abc']);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category_id']);
    }
}
