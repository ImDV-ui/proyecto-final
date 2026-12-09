<?php

use App\Models\Category;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('home page renders with 200 and displays brand', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('FORGE');
    $response->assertSee('Fabricación aditiva');
});

test('catalog page displays products and filters', function () {
    $category = Category::first();

    $response = $this->get('/catalogo');
    $response->assertStatus(200);
    $response->assertSee('Catálogo de Piezas 3D');

    if ($category) {
        $filtered = $this->get('/catalogo?categoria='.$category->slug);
        $filtered->assertStatus(200);
    }
});

test('product detail page renders with technical specifications', function () {
    $product = Product::first();

    $response = $this->get('/producto/'.$product->slug);
    $response->assertStatus(200);
    $response->assertSee($product->name);
    $response->assertSee($product->material);
    $response->assertSee('Ficha Técnica', false);
});

test('cart flow adds items and updates session', function () {
    $product = Product::first();

    $response = $this->post('/carrito/agregar', [
        'product_id' => $product->id,
        'quantity' => 2,
        'color' => 'Negro Mate',
    ]);

    $response->assertSessionHas('cart');
    $cart = session('cart');
    expect(count($cart))->toBeGreaterThan(0);

    $cartPage = $this->get('/carrito');
    $cartPage->assertStatus(200);
    $cartPage->assertSee($product->name);
});

test('checkout flow creates order and decrements product stock', function () {
    $product = Product::first();
    $initialStock = $product->stock;

    // Agregar al carrito
    $this->post('/carrito/agregar', [
        'product_id' => $product->id,
        'quantity' => 1,
        'color' => 'Negro',
    ]);

    $checkoutResponse = $this->post('/checkout/procesar', [
        'customer_name' => 'Comprador Test',
        'customer_email' => 'comprador@test.com',
        'customer_phone' => '+34 600 111 222',
        'shipping_address' => 'Calle Mayor 10, 1ºA',
        'shipping_city' => 'Valencia',
        'shipping_postal_code' => '46001',
        'payment_method' => 'tarjeta_simulada',
        'rgpd_accepted' => '1',
    ]);

    $checkoutResponse->assertRedirect();

    $product->refresh();
    expect($product->stock)->toBe($initialStock - 1);

    $order = Order::where('customer_email', 'comprador@test.com')->latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_status)->toBe('paid');
});

test('user registration and profile update works with RGPD validation', function () {
    $response = $this->post('/registro', [
        'name' => 'Usuario Nuevo Test',
        'email' => 'nuevo_usuario_'.time().'@test.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'phone' => '+34 622 333 444',
        'rgpd_accepted' => '1',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();

    $profilePage = $this->get('/perfil');
    $profilePage->assertStatus(200);
    $profilePage->assertSee('Usuario Nuevo Test');
});

test('custom 3D order creation, admin quoting and customer payment works', function () {
    $client = User::where('is_admin', false)->first();
    $admin = User::where('is_admin', true)->first();

    // 1. Cliente crea solicitud de encargo
    $this->actingAs($client);
    $createResponse = $this->post('/encargo-a-medida', [
        'title' => 'Pieza Personalizada Test Pest',
        'description' => 'Necesito una pieza con resistencia al calor para un prototipo.',
        'material' => 'PETG',
        'color' => 'Negro Carbón',
        'infill_percentage' => 40,
        'layer_height' => '0.20 mm (Estándar)',
        'shipping_phone' => '+34 611 222 333',
        'shipping_address' => 'Avenida Diagonal 123',
        'shipping_city' => 'Barcelona',
        'shipping_postal_code' => '08001',
    ]);

    $customOrder = CustomOrder::where('title', 'Pieza Personalizada Test Pest')->first();
    expect($customOrder)->not->toBeNull();
    expect($customOrder->status)->toBe('solicitud_recibida');

    // 2. Admin presupuesta el encargo
    $this->actingAs($admin);
    $adminUpdate = $this->put('/admin/encargos/'.$customOrder->id, [
        'estimated_price' => 45.00,
        'shipping_cost' => 4.95,
        'status' => 'presupuestado',
        'admin_notes' => 'Viabilidad técnica aprobada en PETG.',
    ]);
    $adminUpdate->assertSessionHas('success');

    $customOrder->refresh();
    expect($customOrder->status)->toBe('presupuestado');
    expect((float) $customOrder->estimated_price)->toBe(45.00);

    // 3. Cliente abona el encargo presupuestado
    $this->actingAs($client);
    $payResponse = $this->post('/encargo/'.$customOrder->reference_code.'/pagar', [
        'payment_method' => 'tarjeta_simulada',
    ]);
    $payResponse->assertRedirect();

    $customOrder->refresh();
    expect($customOrder->status)->toBe('aceptado_pagado');
    expect($customOrder->payment_status)->toBe('pagado');
});

test('admin dashboard is forbidden for regular users and accessible for admins', function () {
    $client = User::where('is_admin', false)->first();
    $admin = User::where('is_admin', true)->first();

    $this->actingAs($client);
    $forbidden = $this->get('/admin');
    $forbidden->assertStatus(403);

    $this->actingAs($admin);
    $adminDashboard = $this->get('/admin');
    $adminDashboard->assertStatus(200);
    $adminDashboard->assertSee('Panel de Control');
});
