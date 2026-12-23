<?php

namespace Tests\Feature;

use App\Models\{Category, Order, Product, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(int $stock = 10): Product
    {
        $cat = Category::create(['name' => 'Test', 'slug' => 'test']);

        return Product::create([
            'category_id' => $cat->id, 'name' => 'Item', 'slug' => 'item',
            'price' => 10, 'stock' => $stock, 'is_active' => true,
        ]);
    }

    private function makeUser(string $role = 'customer', bool $active = true): User
    {
        return User::create([
            'name' => ucfirst($role), 'email' => "$role@test.com",
            'password' => Hash::make('password123'),
            'role' => $role, 'is_active' => $active,
        ]);
    }

    private function placeOrder(User $user, Product $product, int $qty = 3)
    {
        return $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'price' => $product->price,
                'image' => null, 'quantity' => $qty,
            ]]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Test', 'phone' => '012345678', 'address' => 'Phnom Penh',
            ]);
    }

    public function test_checkout_creates_order_and_reduces_stock(): void
    {
        $product  = $this->makeProduct(10);
        $customer = $this->makeUser();

        $this->placeOrder($customer, $product, 3)->assertRedirect();

        $this->assertSame(7, $product->fresh()->stock);
        $this->assertDatabaseHas('orders', ['user_id' => $customer->id, 'total' => 30, 'status' => 'pending']);
    }

    public function test_checkout_fails_gracefully_when_stock_is_not_enough(): void
    {
        $product  = $this->makeProduct(2);
        $customer = $this->makeUser();

        $this->placeOrder($customer, $product, 5)->assertRedirect(route('cart.index'));

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_cancel_restores_stock_only_once(): void
    {
        $product  = $this->makeProduct(10);
        $customer = $this->makeUser();
        $admin    = $this->makeUser('admin');

        $this->placeOrder($customer, $product, 3);
        $order = Order::first();

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'cancelled']);
        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'cancelled']);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_customer_cannot_open_admin_area(): void
    {
        $this->actingAs($this->makeUser())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_blocked_customer_cannot_login(): void
    {
        $this->makeUser('customer', false);

        $this->post(route('login'), ['email' => 'customer@test.com', 'password' => 'password123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $product = $this->makeProduct();
        $owner   = $this->makeUser();
        $this->placeOrder($owner, $product, 1);

        $other = User::create([
            'name' => 'Other', 'email' => 'other@test.com',
            'password' => Hash::make('password123'), 'role' => 'customer', 'is_active' => true,
        ]);

        $this->actingAs($other)->get(route('orders.show', Order::first()))->assertForbidden();
    }
}