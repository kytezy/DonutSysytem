<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_read_profile_with_sanctum_token(): void
    {
        $user = User::factory()->create([
            'email' => 'mobile-admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'feature-test',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'user']);

        $this->withHeader('Authorization', 'Bearer '.$login->json('token'))
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_admin_can_create_update_list_and_delete_products_through_api(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_admin' => true,
        ]);
        $category = Category::create(['name' => 'API Donuts']);

        Sanctum::actingAs($admin);

        $created = $this->postJson('/api/products', [
            'name' => 'API Glazed',
            'description' => 'Created through the REST API.',
            'price' => 45.5,
            'category_id' => $category->id,
            'image' => 'https://example.com/api-glazed.jpg',
            'is_featured' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'API Glazed');

        $productId = $created->json('data.id');

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('data.0.id', $productId);

        $this->putJson("/api/products/{$productId}", [
            'name' => 'API Chocolate',
            'description' => 'Updated through the REST API.',
            'price' => 55,
            'category_id' => $category->id,
            'image' => 'https://example.com/api-chocolate.jpg',
            'is_featured' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'API Chocolate');

        $this->deleteJson("/api/products/{$productId}")
            ->assertOk();

        $this->assertDatabaseMissing('products', ['id' => $productId]);
    }

    public function test_customer_can_create_order_with_related_items_through_api(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'is_admin' => false,
        ]);
        $category = Category::create(['name' => 'Filled']);
        $product = Product::create([
            'name' => 'API Strawberry',
            'description' => 'Filled donut.',
            'price' => 35,
            'category_id' => $category->id,
            'is_featured' => false,
        ]);

        Sanctum::actingAs($customer);

        $response = $this->postJson('/api/orders', [
            'phone' => '09171234567',
            'address' => '123 Donut Street',
            'city' => 'Manila',
            'shipping_method' => 'Standard Delivery',
            'payment_method' => 'Cash on Delivery',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ])
            ->assertCreated()
            ->assertJsonPath('data.total', '70.00');

        $this->assertDatabaseHas('orders', [
            'id' => $response->json('data.id'),
            'user_id' => $customer->id,
            'status' => 'Pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $response->json('data.id'),
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }
}
