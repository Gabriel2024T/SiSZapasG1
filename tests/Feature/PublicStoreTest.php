<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

function crearProductoPrueba(): Product
{
    $marca = Brand::create([
        'nombre' => 'Nike',
        'logo' => 'marcas/nike.png',
        'activo' => true,
    ]);

    $categoria = Category::create([
        'nombre' => 'Running',
        'activo' => true,
    ]);

    $producto = Product::create([
        'brand_id' => $marca->id,
        'category_id' => $categoria->id,
        'nombre' => 'Nike Pegasus 41',
        'sku' => 'NK-PEG41',
        'descripcion' => 'Zapatilla de prueba.',
        'precio' => 459.90,
        'precio_anterior' => 549.90,
        'imagen' => 'zapatillas/nike-pegasus-41.webp',
        'destacado' => true,
        'activo' => true,
    ]);

    $producto->sizes()->create(['talla' => '40', 'stock' => 5]);
    $producto->sizes()->create(['talla' => '41', 'stock' => 0]);

    return $producto;
}

test('all public store pages render dynamic data without livewire or flux', function () {
    $producto = crearProductoPrueba();

    $rutas = [
        route('home'),
        route('tienda'),
        route('tienda.marcas'),
        route('ofertas'),
        route('contacto'),
        route('tienda.producto', $producto),
        route('carrito'),
    ];

    foreach ($rutas as $ruta) {
        $response = $this->get($ruta);
        $response->assertOk();
        $response->assertDontSee('wire:id', false);
        $response->assertDontSee('flux-scripts', false);
    }

    $this->get(route('tienda'))
        ->assertSee('Nike Pegasus 41')
        ->assertSee('zapatillas/nike-pegasus-41.webp', false);

    $this->get(route('tienda.marcas'))
        ->assertSee('marcas/nike.png', false)
        ->assertSee('Nike Pegasus 41');

    $this->get(route('ofertas'))
        ->assertSee('Nike Pegasus 41')
        ->assertSee('-16%');
});

test('customer can add to cart, update quantity, checkout, decrement stock, and see order', function () {
    $producto = crearProductoPrueba();
    $cliente = User::factory()->create(['is_admin' => false]);

    $this->actingAs($cliente);

    // 1. Agregar al carrito desde detalle de producto
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 1,
    ])->assertRedirect(route('carrito'));

    $this->get(route('carrito'))
        ->assertOk()
        ->assertSee('Nike Pegasus 41')
        ->assertSee('Talla 40');

    // 2. Aumentar cantidad a 2
    $this->post(route('carrito.actualizar'), [
        'key' => $producto->id.'-40',
        'delta' => 1,
    ])->assertRedirect(route('carrito'));

    // 3. Confirmar pedido con boleta
    $respuesta = $this->post(route('carrito.confirmar'), [
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '987654321',
        'direccion' => 'Av. Siempre Viva 742',
        'metodo_pago' => 'yape',
        'tipo_comprobante' => 'boleta',
        'dni' => '71234567',
        'nombres_boleta' => $cliente->name,
    ]);

    $order = Order::with('items')->where('user_id', $cliente->id)->first();
    expect($order)->not->toBeNull();
    $respuesta->assertRedirect(route('comprobante.mostrar', $order));
    expect((float) $order->total)->toBe(919.80);
    expect($order->items)->toHaveCount(1);
    expect($order->items->first()->cantidad)->toBe(2);
    expect($order->tipo_comprobante)->toBe('boleta');
    expect($order->documento_tipo)->toBe('DNI');
    expect($order->documento_numero)->toBe('71234567');

    // Stock decrementado de 5 a 3
    expect($producto->sizes()->where('talla', '40')->value('stock'))->toBe(3);

    // Pedido visible en /mis-pedidos
    $this->get(route('mis-pedidos'))
        ->assertOk()
        ->assertSee($order->codigo)
        ->assertSee('Nike Pegasus 41');
});
