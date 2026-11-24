<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

function crearProductoParaComprobante(): Product
{
    $marca = Brand::firstOrCreate(['nombre' => 'Adidas'], ['activo' => true]);
    $categoria = Category::firstOrCreate(['nombre' => 'Casual'], ['activo' => true]);

    $producto = Product::create([
        'brand_id' => $marca->id,
        'category_id' => $categoria->id,
        'nombre' => 'Adidas Samba OG',
        'sku' => 'AD-SMBA-'.uniqid(),
        'descripcion' => 'Clásica zapatilla.',
        'precio' => 399.90,
        'activo' => true,
    ]);

    $producto->sizes()->create(['talla' => '42', 'stock' => 6]);

    return $producto;
}

test('customer can complete checkout with boleta, view receipt, and download pdf', function () {
    $producto = crearProductoParaComprobante();
    $cliente = User::factory()->create(['is_admin' => false]);

    $this->actingAs($cliente);

    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '42',
        'cantidad' => 2,
    ])->assertRedirect(route('carrito'));

    $this->get(route('carrito'))
        ->assertOk()
        ->assertSee('Tipo de comprobante');

    $token = session('checkout_token');

    $response = $this->post(route('carrito.confirmar'), [
        'checkout_token' => $token,
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '999111222',
        'direccion' => 'Jr. Comercio 123',
        'metodo_pago' => 'tarjeta',
        'tipo_comprobante' => 'boleta',
        'dni' => '45678912',
        'nombres_boleta' => 'Juan Pérez Quispe',
    ]);

    $order = Order::with('items')->where('user_id', $cliente->id)->first();
    expect($order)->not->toBeNull();
    expect($order->tipo_comprobante)->toBe('boleta');
    expect($order->numero_comprobante)->toStartWith('B001-');
    expect($order->documento_tipo)->toBe('DNI');
    expect($order->documento_numero)->toBe('45678912');
    expect($order->documento_nombre)->toBe('Juan Pérez Quispe');
    expect((float) $order->subtotal)->toBe(799.80);
    expect((float) $order->total)->toBe(799.80);
    expect($producto->sizes()->where('talla', '42')->value('stock'))->toBe(4);

    $response->assertRedirect(route('comprobante.mostrar', $order));

    // Reenvío del mismo checkout_token NO crea pedido duplicado ni descuenta stock otra vez
    $this->post(route('carrito.confirmar'), [
        'checkout_token' => $token,
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '999111222',
        'direccion' => 'Jr. Comercio 123',
        'metodo_pago' => 'tarjeta',
        'tipo_comprobante' => 'boleta',
        'dni' => '45678912',
        'nombres_boleta' => 'Juan Pérez Quispe',
    ])->assertRedirect(route('comprobante.mostrar', $order));

    expect(Order::count())->toBe(1);
    expect($producto->sizes()->where('talla', '42')->value('stock'))->toBe(4);

    // Página de comprobante del cliente (sencilla, sin selector 58mm/80mm ni imprimir ticket)
    $this->get(route('comprobante.mostrar', $order))
        ->assertOk()
        ->assertSee('¡Gracias por tu compra!')
        ->assertSee($order->codigo)
        ->assertSee($order->numero_comprobante)
        ->assertSee('45678912')
        ->assertSee('Juan Pérez Quispe')
        ->assertSee('Adidas Samba OG')
        ->assertSee('Descargar boleta PDF')
        ->assertSee('Volver a la tienda')
        ->assertDontSee('Imprimir ticket')
        ->assertDontSee('58 mm')
        ->assertDontSee('80 mm');

    // Descarga PDF real del cliente
    $pdf = $this->get(route('comprobante.pdf', $order));
    $pdf->assertOk();
    expect($pdf->headers->get('Content-Type'))->toContain('application/pdf');
    expect(substr($pdf->getContent(), 0, 5))->toBe('%PDF-');

    // El cliente NO puede acceder a las rutas administrativas de impresión térmica ni A4
    $this->get(route('comprobante.ticket', ['order' => $order, 'formato' => '80']))->assertForbidden();
    $this->get(route('comprobante.a4', ['order' => $order]))->assertForbidden();
});

test('customer can complete checkout with factura and validates dni/ruc', function () {
    $producto = crearProductoParaComprobante();
    $cliente = User::factory()->create(['is_admin' => false]);

    $this->actingAs($cliente);

    $this->post(route('carrito.agregar'), [
        'product_id' => $producto->id,
        'talla' => '42',
        'cantidad' => 1,
    ]);

    // DNI inválido en boleta
    $this->post(route('carrito.confirmar'), [
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '987654321',
        'direccion' => 'Av. Lima 100',
        'metodo_pago' => 'efectivo',
        'tipo_comprobante' => 'boleta',
        'dni' => '1234',
        'nombres_boleta' => 'Juan',
    ])->assertSessionHasErrors('dni');

    // RUC inválido en factura
    $this->post(route('carrito.confirmar'), [
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '987654321',
        'direccion' => 'Av. Lima 100',
        'metodo_pago' => 'efectivo',
        'tipo_comprobante' => 'factura',
        'ruc' => '123456',
        'razon_social' => '',
        'direccion_fiscal' => '',
    ])->assertSessionHasErrors(['ruc', 'razon_social', 'direccion_fiscal']);

    // Factura válida
    $res = $this->post(route('carrito.confirmar'), [
        'cliente' => $cliente->name,
        'email' => $cliente->email,
        'telefono' => '987654321',
        'direccion' => 'Av. Lima 100',
        'metodo_pago' => 'yape',
        'tipo_comprobante' => 'factura',
        'ruc' => '20123456789',
        'razon_social' => 'Comercial Zapatillas SAC',
        'direccion_fiscal' => 'Av. Arequipa 450, Lima',
    ]);

    $order = Order::where('user_id', $cliente->id)->first();
    expect($order)->not->toBeNull();
    expect($order->tipo_comprobante)->toBe('factura');
    expect($order->numero_comprobante)->toStartWith('F001-');
    expect($order->documento_tipo)->toBe('RUC');
    expect($order->documento_numero)->toBe('20123456789');
    expect($order->documento_nombre)->toBe('Comercial Zapatillas SAC');
    expect($order->direccion_fiscal)->toBe('Av. Arequipa 450, Lima');

    $res->assertRedirect(route('comprobante.mostrar', $order));

    $this->get(route('comprobante.mostrar', $order))
        ->assertOk()
        ->assertSee('FACTURA')
        ->assertSee('20123456789')
        ->assertSee('Comercial Zapatillas SAC')
        ->assertSee('Av. Arequipa 450, Lima')
        ->assertSee('Descargar factura PDF')
        ->assertDontSee('Imprimir ticket');
});

test('receipts are protected so clients cannot view other clients orders while admins can', function () {
    $clienteA = User::factory()->create(['is_admin' => false]);
    $clienteB = User::factory()->create(['is_admin' => false]);
    $admin = User::factory()->create(['is_admin' => true]);

    $pedidoA = Order::create([
        'user_id' => $clienteA->id,
        'codigo' => 'PED-PROPIO1',
        'tipo_comprobante' => 'boleta',
        'numero_comprobante' => 'B001-00000001',
        'documento_tipo' => 'DNI',
        'documento_numero' => '70112233',
        'documento_nombre' => $clienteA->name,
        'cliente' => $clienteA->name,
        'email' => $clienteA->email,
        'telefono' => '999000111',
        'direccion' => 'Calle 1',
        'metodo_pago' => 'yape',
        'subtotal' => 459.90,
        'total' => 459.90,
    ]);

    // Invitado no puede ver el comprobante del cliente A
    $this->get(route('comprobante.mostrar', $pedidoA))->assertForbidden();
    $this->get(route('comprobante.pdf', $pedidoA))->assertForbidden();

    // Cliente B no puede ver ni descargar el comprobante del cliente A
    $this->actingAs($clienteB);
    $this->get(route('comprobante.mostrar', $pedidoA))->assertForbidden();
    $this->get(route('comprobante.pdf', $pedidoA))->assertForbidden();

    // Cliente A sí puede ver y descargar su comprobante, pero no las rutas de impresión del admin
    $this->actingAs($clienteA);
    $this->get(route('comprobante.mostrar', $pedidoA))
        ->assertOk()
        ->assertDontSee('Imprimir ticket')
        ->assertDontSee('58 mm')
        ->assertDontSee('80 mm');
    $this->get(route('comprobante.pdf', $pedidoA))->assertOk();
    $this->get(route('comprobante.ticket', ['order' => $pedidoA, 'formato' => '80']))->assertForbidden();
    $this->get(route('comprobante.a4', ['order' => $pedidoA]))->assertForbidden();

    // Administrador puede consultar comprobantes, PDF, impresión A4 y ticket térmico 80mm / 58mm
    $this->actingAs($admin);
    $this->get(route('comprobante.mostrar', $pedidoA))->assertOk();
    $this->get(route('comprobante.pdf', $pedidoA))->assertOk();
    $this->get(route('comprobante.a4', ['order' => $pedidoA, 'auto' => 1]))
        ->assertOk()
        ->assertSee('Imprimir en A4')
        ->assertSee('389.75')
        ->assertSee('70.15');
    $this->get(route('ventas'))->assertOk()->assertSee('B001-00000001');

    // Ticket 80mm (solo admin)
    $this->get(route('comprobante.ticket', ['order' => $pedidoA, 'formato' => '80', 'auto' => 1]))
        ->assertOk()
        ->assertSee('/css/ticket-80mm.css', false)
        ->assertSee('data-auto-print="1"', false)
        ->assertSee('ZAPATILLAS.')
        ->assertSee('B001-00000001')
        ->assertSee('PED-PROPIO1')
        ->assertSee('70112233')
        ->assertSee('Valor venta (sin IGV):')
        ->assertSee('IGV (18%):')
        ->assertSee('389.75')
        ->assertSee('70.15')
        ->assertSee('459.90')
        ->assertSee('Gracias por tu compra');

    // Ticket 58mm (solo admin)
    $this->get(route('comprobante.ticket', ['order' => $pedidoA, 'formato' => '58']))
        ->assertOk()
        ->assertSee('/css/ticket-58mm.css', false)
        ->assertSee('data-auto-print="0"', false)
        ->assertSee('ticket-58mm', false);

    // Otro cliente NO puede abrir el ticket térmico ni A4 ni comprobante de cliente A
    $this->actingAs($clienteB);
    $this->get(route('comprobante.ticket', ['order' => $pedidoA, 'formato' => '80']))->assertForbidden();
    $this->get(route('comprobante.ticket', ['order' => $pedidoA, 'formato' => '58']))->assertForbidden();
    $this->get(route('comprobante.a4', ['order' => $pedidoA]))->assertForbidden();

    // Imprimir ticket nunca duplica pedidos
    expect(Order::count())->toBe(1);
});
