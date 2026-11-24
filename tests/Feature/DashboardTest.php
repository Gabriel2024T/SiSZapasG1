<?php

use App\Models\User;

test('guests are redirected to the login page on admin routes', function (string $uri) {
    $response = $this->get($uri);
    $response->assertRedirect(route('login'));
})->with(['/dashboard', '/productos', '/categorias', '/marcas', '/ventas']);

test('customers cannot access any admin route', function (string $uri) {
    $customer = User::factory()->create(['is_admin' => false]);
    $this->actingAs($customer);

    $response = $this->get($uri);
    $response->assertForbidden();
})->with(['/dashboard', '/productos', '/categorias', '/marcas', '/ventas']);

test('unverified newly registered customers are still blocked from admin routes', function (string $uri) {
    $customer = User::factory()->unverified()->create(['is_admin' => false]);
    $this->actingAs($customer);

    $response = $this->get($uri);
    $response->assertForbidden();
})->with(['/dashboard', '/productos', '/categorias', '/marcas', '/ventas']);

test('administrators can visit all admin routes', function (string $uri) {
    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin);

    $response = $this->get($uri);
    $response->assertOk();
})->with(['/dashboard', '/productos', '/categorias', '/marcas', '/ventas']);
