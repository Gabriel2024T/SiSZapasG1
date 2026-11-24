<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

function crearZapatillaConStock(array $tallasStock): Product
{
    $marca = Brand::firstOrCreate(['nombre' => 'Nike'], ['activo' => true]);
    $categoria = Category::firstOrCreate(['nombre' => 'Running'], ['activo' => true]);

    $producto = Product::create([
        'brand_id' => $marca->id,
        'category_id' => $categoria->id,
        'nombre' => 'Nike Pegasus 41',
        'sku' => 'NK-TEST-'.uniqid(),
        'descripcion' => 'Zapatilla de prueba para stock.',
        'precio' => 459.90,
        'activo' => true,
    ]);

    foreach ($tallasStock as $talla => $stock) {
        $producto->sizes()->create(['talla' => (string) $talla, 'stock' => $stock]);
    }

    return $producto;
}

test('product with available stock enables available sizes, disables zero-stock sizes, and blocks zero-stock size in backend', function () {
    $producto = crearZapatillaConStock(['39' => 0, '40' => 3]);

    $this->get(route('tienda.producto', $producto))
        ->assertOk()
        ->assertDontSee('PRODUCTO NO DISPONIBLE')
        ->assertSee('btn-primario', false)
        ->assertSee('size-option-disabled', false)
        ->assertSee('data-talla="40"', false)
        ->assertSee('data-stock="3"', false);

    // Backend bloquea intentar agregar una talla con stock 0
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '39',
        'cantidad' => 1,
    ])->assertSessionHasErrors('talla');

    expect(session('cart', []))->toBeEmpty();

    // Talla disponible sí permite agregar
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 2,
    ])->assertRedirect(route('carrito'));

    expect(session('cart')[$producto->id.'-40']['cantidad'])->toBe(2);
});

test('product with zero stock in all sizes shows PRODUCTO NO DISPONIBLE, disables button, and blocks backend purchase', function () {
    $producto = crearZapatillaConStock(['39' => 0, '40' => 0, '41' => 0]);

    $this->get(route('tienda.producto', $producto))
        ->assertOk()
        ->assertSee('PRODUCTO NO DISPONIBLE')
        ->assertSee('btn-agotado', false)
        ->assertDontSee('size-option-btn', false);

    // Backend bloquea la compra aunque envíen POST directo
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 1,
    ])->assertSessionHasErrors('stock');

    expect(session('cart', []))->toBeEmpty();
});

test('insufficient stock is blocked with maximum stock message in product detail, cart, and checkout', function () {
    $producto = crearZapatillaConStock(['40' => 3]);
    $cliente = User::factory()->create(['is_admin' => false]);
    $this->actingAs($cliente);

    // 1. En página de producto: pedir 5 cuando hay 3
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 5,
    ])->assertSessionHasErrors('cantidad');

    expect(session('errors')->first('cantidad'))->toContain('3');

    // 2. Agregar 2 (válido) y luego intentar agregar 2 más (total 4 > stock 3)
    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 2,
    ])->assertRedirect(route('carrito'));

    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '40',
        'cantidad' => 2,
    ])->assertSessionHasErrors('cantidad');

    expect(session('errors')->first('cantidad'))->toContain('3');

    // 3. En el carrito: subir a 3 (válido) y luego intentar subir a 4 (bloqueado con aviso de stock máximo 3)
    $key = $producto->id.'-40';
    $this->post(route('carrito.actualizar'), ['key' => $key, 'delta' => 1])->assertRedirect(route('carrito'));
    expect(session('cart')[$key]['cantidad'])->toBe(3);

    $this->post(route('carrito.actualizar'), ['key' => $key, 'delta' => 1])
        ->assertRedirect(route('carrito'))
        ->assertSessionHasErrors('stock');
    expect(session('errors')->first('stock'))->toContain('3');

    // 4. Al confirmar el pedido: si el stock real en BD baja a 1, bloquea el pedido y no descuenta stock
    $producto->sizes()->where('talla', '40')->update(['stock' => 1]);

    $this->post(route('carrito.confirmar'), [
        'checkout_token' => session('checkout_token'),
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '987654321',
        'direccion' => 'Av. Principal 100',
        'metodo_pago' => 'yape',
        'tipo_comprobante' => 'boleta',
        'dni' => '71234567',
        'nombres_boleta' => $cliente->name,
    ])->assertRedirect(route('carrito'))
        ->assertSessionHasErrors('stock');

    expect(session('errors')->first('stock'))->toContain('1');
    expect(Order::count())->toBe(0);
    expect($producto->sizes()->where('talla', '40')->value('stock'))->toBe(1);
});
