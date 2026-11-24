<?php

use App\Livewire\ProductMain;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

test('admin can create, edit, and remove product discounts and offers page syncs automatically', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $marca = Brand::create(['nombre' => 'Nike', 'activo' => true]);
    $categoria = Category::create(['nombre' => 'Casual', 'activo' => true]);

    $this->actingAs($admin);

    // 1. Crear producto con 17% de descuento desde el panel
    Livewire::test(ProductMain::class)
        ->call('create')
        ->set('brand_id', (string) $marca->id)
        ->set('category_id', (string) $categoria->id)
        ->set('nombre', 'Nike Air Max 90')
        ->set('sku', 'NK-AM90-TEST')
        ->set('precio', '529.90')
        ->set('en_oferta', true)
        ->set('descuento_porcentaje', '17')
        ->set('stocks.40', 5)
        ->assertSee('439.82')
        ->call('save')
        ->assertHasNoErrors();

    $product = Product::where('sku', 'NK-AM90-TEST')->first();
    expect($product)->not->toBeNull();
    expect((float) $product->precio_anterior)->toBe(529.90);
    expect((float) $product->precio)->toBe(439.82);
    expect($product->porcentajeDescuento())->toBe(17);

    // Aparece automáticamente en /ofertas con porcentaje, tachado, final y ahorro
    $this->get(route('ofertas'))
        ->assertOk()
        ->assertSee('Nike Air Max 90')
        ->assertSee('-17%')
        ->assertSee('529.90')
        ->assertSee('439.82')
        ->assertSee('Ahorras S/ 90.08');

    // 2. Modificar el descuento de 17% a 25% conservando el precio original (529.90)
    Livewire::test(ProductMain::class)
        ->call('edit', $product->id)
        ->assertSet('precio', '529.90')
        ->assertSet('en_oferta', true)
        ->assertSet('descuento_porcentaje', '17')
        ->set('descuento_porcentaje', '25')
        ->call('save')
        ->assertHasNoErrors();

    $product->refresh();
    expect((float) $product->precio_anterior)->toBe(529.90);
    expect((float) $product->precio)->toBe(397.43);
    expect($product->porcentajeDescuento())->toBe(25);
    expect($product->sizes()->where('talla', '40')->value('stock'))->toBe(5);

    $this->get(route('ofertas'))
        ->assertOk()
        ->assertSee('-25%')
        ->assertSee('397.43');

    // 3. Quitar el descuento restaura el precio original y saca el producto de /ofertas
    Livewire::test(ProductMain::class)
        ->call('edit', $product->id)
        ->call('quitarDescuento')
        ->call('save')
        ->assertHasNoErrors();

    $product->refresh();
    expect($product->precio_anterior)->toBeNull();
    expect((float) $product->precio)->toBe(529.90);
    expect($product->tieneDescuento())->toBeFalse();

    $this->get(route('ofertas'))
        ->assertOk()
        ->assertDontSee('Nike Air Max 90');
});

test('discount validation rejects negative, zero, and 100 or higher percentages', function (string $valorInvalido) {
    $admin = User::factory()->create(['is_admin' => true]);
    $marca = Brand::create(['nombre' => 'Adidas', 'activo' => true]);
    $categoria = Category::create(['nombre' => 'Running', 'activo' => true]);

    $this->actingAs($admin);

    Livewire::test(ProductMain::class)
        ->call('create')
        ->set('brand_id', (string) $marca->id)
        ->set('category_id', (string) $categoria->id)
        ->set('nombre', 'Adidas Ultraboost')
        ->set('sku', 'AD-ULTB-VAL')
        ->set('precio', '649.90')
        ->set('en_oferta', true)
        ->set('descuento_porcentaje', $valorInvalido)
        ->call('save')
        ->assertHasErrors(['descuento_porcentaje']);
})->with(['-10', '0', '100', '150']);
