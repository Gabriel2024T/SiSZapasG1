<?php

use App\Models\Order;
use App\Models\User;

test('guests are redirected to login when visiting mis pedidos', function () {
    $this->get(route('mis-pedidos'))->assertRedirect(route('login'));
});

test('customers can view the store, cart, and only their own orders', function () {
    $cliente = User::factory()->create(['is_admin' => false]);
    $otroCliente = User::factory()->create(['is_admin' => false]);

    $miPedido = Order::create([
        'user_id' => $cliente->id,
        'codigo' => 'PED-CLIENTE1',
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '999888777',
        'direccion' => 'Av. Principal 123',
        'metodo_pago' => 'yape',
        'total' => 459.90,
        'estado' => 'pendiente',
    ]);

    Order::create([
        'user_id' => $otroCliente->id,
        'codigo' => 'PED-OTROUSER',
        'cliente' => $otroCliente->name,
        'email' => $otroCliente->email,
        'telefono' => '911222333',
        'direccion' => 'Jr. Otra Calle 456',
        'metodo_pago' => 'efectivo',
        'total' => 399.90,
        'estado' => 'pagado',
    ]);

    $this->actingAs($cliente);

    $this->get(route('tienda'))->assertOk();
    $this->get(route('carrito'))->assertOk();

    $this->get(route('mis-pedidos'))
        ->assertOk()
        ->assertSee($miPedido->codigo)
        ->assertDontSee('PED-OTROUSER');
});
