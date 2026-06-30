<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(LazilyRefreshDatabase::class);

test('guest can view the welcome landing page', function () {
    $response = $this->get('/');
    $response->assertSuccessful();
    $response->assertSee('SHUTSTORE');
});

test('guest can view the shop catalog', function () {
    $product = Product::factory()->create(['name' => 'Balón de Baloncesto Spalding']);

    $response = $this->get('/shop');
    $response->assertSuccessful();
    $response->assertSee('Balón de Baloncesto Spalding');
});

test('user can register successfully', function () {
    $response = $this->post('/register', [
        'name' => 'Nuevo Cliente',
        'email' => 'nuevo@cliente.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'client',
    ]);

    $response->assertRedirect('/shop');
    $this->assertDatabaseHas('users', [
        'email' => 'nuevo@cliente.com',
        'role' => 'client',
    ]);
});

test('user can log in successfully', function () {
    $user = User::factory()->create([
        'email' => 'test@user.com',
        'password' => bcrypt('password123'),
        'role' => 'client',
    ]);

    $response = $this->post('/login', [
        'email' => 'test@user.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/shop');
    $this->assertAuthenticatedAs($user);
});

test('admin is redirected to dashboard after login', function () {
    $admin = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
        'role' => 'admin',
    ]);

    $response = $this->post('/login', [
        'email' => 'admin@test.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
});

test('cart actions work asynchronously', function () {
    $product = Product::factory()->create(['stock' => 10, 'price' => 50.00]);

    // 1. Add to cart
    $response = $this->postJson('/shop/cart/add', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'success' => true,
        'cart_count' => 1,
    ]);

    // Verify session
    $cart = session('cart');
    expect($cart)->toHaveCount(1);
    expect($cart[$product->id]['quantity'])->toBe(2);

    // 2. Update cart quantity
    $response = $this->postJson('/shop/cart/update', [
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'success' => true,
        'cart_count' => 1,
        'total' => '250.00',
    ]);

    expect(session('cart')[$product->id]['quantity'])->toBe(5);

    // 3. Remove item
    $response = $this->postJson('/shop/cart/remove', [
        'product_id' => $product->id,
    ]);

    $response->assertSuccessful();
    $response->assertJson([
        'success' => true,
        'cart_count' => 0,
        'total' => '0.00',
    ]);

    expect(session('cart'))->toBeEmpty();
});

test('checkout reduces product stock and creates order', function () {
    Mail::fake();

    $client = User::factory()->create(['role' => 'client']);
    $product = Product::factory()->create(['stock' => 20, 'price' => 10.00]);

    // Add product to cart in session
    $this->actingAs($client);

    session(['cart' => [
        $product->id => [
            'id' => $product->id,
            'name' => $product->name,
            'price' => 10.00,
            'quantity' => 3,
            'image_path' => null,
            'stock' => 20,
        ],
    ]]);

    // Submit checkout
    $response = $this->post('/shop/checkout', [
        'address' => 'Av. Los Laureles 123',
        'phone' => '+591 76543210',
    ]);

    $response->assertRedirect('/shop/orders');

    // Assert order was created
    $this->assertDatabaseHas('orders', [
        'user_id' => $client->id,
        'total' => 30.00,
        'status' => 'pending',
        'address' => 'Av. Los Laureles 123',
        'phone' => '+591 76543210',
    ]);

    // Assert stock was reduced
    $product->refresh();
    expect($product->stock)->toBe(17);

    // Assert cart session was cleared
    expect(session('cart'))->toBeNull();
});

test('client can cancel pending order and restore stock', function () {
    $client = User::factory()->create(['role' => 'client']);
    $product = Product::factory()->create(['stock' => 10]);

    $order = Order::create([
        'user_id' => $client->id,
        'total' => $product->price * 2,
        'status' => 'pending',
        'address' => 'Calle Falsa 123',
        'phone' => '12345678',
    ]);

    $order->products()->attach($product->id, [
        'quantity' => 2,
        'price' => $product->price,
    ]);

    // Reduce stock initially (simulating purchase)
    $product->decrement('stock', 2);

    $this->actingAs($client);

    $response = $this->post("/shop/orders/{$order->id}/cancel");

    $response->assertRedirect();
    $order->refresh();
    expect($order->status)->toBe('cancelled');

    // Assert stock was restored
    $product->refresh();
    expect($product->stock)->toBe(10);
});

test('non-admin is forbidden to access admin dashboard', function () {
    $client = User::factory()->create(['role' => 'client']);

    $this->actingAs($client);

    $response = $this->get('/admin/dashboard');
    $response->assertForbidden();
});

test('admin can access dashboard and metrics render successfully', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin);

    $response = $this->get('/admin/dashboard');
    $response->assertSuccessful();
    $response->assertSee('PANEL DE CONTROL');
});

test('admin can manage products through CRUD', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    // 1. Create a product
    $response = $this->post('/admin/products', [
        'name' => 'Raqueta de Tenis Head',
        'barcode' => '9988776655443',
        'price' => 150.00,
        'stock' => 15,
        'description' => 'Raqueta profesional grafeno',
    ]);

    $response->assertRedirect('/admin/products');
    $this->assertDatabaseHas('products', [
        'name' => 'Raqueta de Tenis Head',
        'barcode' => '9988776655443',
    ]);

    $product = Product::where('barcode', '9988776655443')->first();

    // 2. Update the product
    $response = $this->put("/admin/products/{$product->id}", [
        'name' => 'Raqueta de Tenis Head Pro',
        'barcode' => '9988776655443',
        'price' => 175.00,
        'stock' => 12,
        'description' => 'Raqueta profesional grafeno optimizado',
    ]);

    $response->assertRedirect('/admin/products');
    $this->assertDatabaseHas('products', [
        'name' => 'Raqueta de Tenis Head Pro',
        'price' => 175.00,
    ]);

    // 3. Delete the product
    $response = $this->delete("/admin/products/{$product->id}");
    $response->assertRedirect('/admin/products');
    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});
