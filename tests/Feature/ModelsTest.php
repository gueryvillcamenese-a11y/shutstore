<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('database has seeded admin and client users', function () {
    // Run seeders
    $this->seed(UserSeeder::class);

    $admin = User::where('email', 'admin@antigravity.com')->first();
    $client = User::where('email', 'client@antigravity.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and($admin->isAdmin())->toBeTrue()
        ->and($admin->isClient())->toBeFalse();

    expect($client)->not->toBeNull()
        ->and($client->role)->toBe('client')
        ->and($client->isAdmin())->toBeFalse()
        ->and($client->isClient())->toBeTrue();
});

test('database has seeded products correctly', function () {
    $this->seed(ProductSeeder::class);

    expect(Product::count())->toBeGreaterThanOrEqual(10);

    $soccerBall = Product::where('barcode', '7501025408901')->first();
    expect($soccerBall)->not->toBeNull()
        ->and($soccerBall->name)->toBe('Balón de Fútbol Wilson Pro')
        ->and($soccerBall->price)->toEqual(29.99)
        ->and($soccerBall->stock)->toBe(50);
});

test('order can be created and is associated with user and products', function () {
    $this->seed(UserSeeder::class);
    $this->seed(ProductSeeder::class);

    $client = User::where('email', 'client@antigravity.com')->first();
    $product1 = Product::first();
    $product2 = Product::skip(1)->first();

    // Create Order
    $order = Order::create([
        'user_id' => $client->id,
        'total' => 149.98,
        'status' => 'completed',
    ]);

    // Associate products using pivot table
    $order->products()->attach([
        $product1->id => ['quantity' => 1, 'price' => $product1->price],
        $product2->id => ['quantity' => 1, 'price' => $product2->price],
    ]);

    // Verify order relationships
    expect($order->user->id)->toBe($client->id);
    expect($order->products)->toHaveCount(2);

    // Verify pivot values
    $orderedProduct = $order->products()->where('product_id', $product1->id)->first();
    expect($orderedProduct->pivot->quantity)->toBe(1);
    expect($orderedProduct->pivot->price)->toEqual($product1->price);
});
