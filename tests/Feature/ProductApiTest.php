<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_endpoint_returns_products_with_categories(): void
    {
        DB::table('categories')->insert([
            'categoryid' => 2,
            'categoryname' => 'Soft Drink',
            'description' => 'Soft drinks',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'productid' => 16,
            'productname' => 'Dunut 2',
            'price' => 0.25,
            'quantity' => 250,
            'amount' => 62.50,
            'description' => 'Test Food',
            'catid' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.productid', 16)
            ->assertJsonPath('data.0.category.categoryid', 2)
            ->assertJsonPath('data.0.category.categoryname', 'Soft Drink');
    }

    public function test_update_updates_product_and_recalculates_amount(): void
    {
        DB::table('categories')->insert([
            'categoryid' => 2,
            'categoryname' => 'Soft Drink',
            'description' => 'Soft drinks',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'productid' => 16,
            'productname' => 'Water',
            'price' => 10,
            'quantity' => 100,
            'amount' => 1000,
            'description' => 'Old description',
            'catid' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->putJson('/api/products/16', [
            'productname' => 'Water',
            'price' => 12.5,
            'quantity' => 2399,
            'description' => 'add water',
            'catid' => 2,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Product updated successfully.')
            ->assertJsonPath('data.productid', 16)
            ->assertJsonPath('data.productname', 'Water')
            ->assertJsonPath('data.amount', 29987.5);

        $this->assertDatabaseHas('products', [
            'productid' => 16,
            'productname' => 'Water',
            'quantity' => 2399,
            'description' => 'add water',
            'catid' => 2,
        ]);
    }
}
