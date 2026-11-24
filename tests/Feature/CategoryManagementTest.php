<?php

use App\Livewire\CategoryMain;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('solo el administrador puede acceder a la gestion de categorias', function () {
    $this->get(route('categorias'))
        ->assertRedirect(route('login'));

    $cliente = User::factory()->create(['is_admin' => false]);
    $this->actingAs($cliente)
        ->get(route('categorias'))
        ->assertForbidden();

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)
        ->get(route('categorias'))
        ->assertOk()
        ->assertSee('Categorías');
});

test('el administrador puede subir, reemplazar y eliminar la imagen de una categoria y el inicio se actualiza automaticamente', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $brand = Brand::create(['nombre' => 'Nike', 'activo' => true]);
    $running = Category::create(['nombre' => 'Running', 'activo' => true, 'orden' => 1]);

    Product::create([
        'sku' => 'RUN-001',
        'nombre' => 'Air Zoom Pegasus',
        'brand_id' => $brand->id,
        'category_id' => $running->id,
        'precio' => 450,
        'activo' => true,
    ]);

    $this->actingAs($admin);

    // 1. Subir imagen inicial (PNG)
    $imagenInicial = UploadedFile::fake()->image('running-inicial.png', 800, 600);

    Livewire::test(CategoryMain::class)
        ->call('edit', $running->id)
        ->set('imagen', $imagenInicial)
        ->call('save')
        ->assertHasNoErrors();

    $running->refresh();
    expect($running->imagen)->not->toBeNull();
    Storage::disk('public')->assertExists($running->imagen);
    $primeraImagen = $running->imagen;

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('storage/'.$primeraImagen, false)
        ->assertSee('1 producto disponible');

    // 2. Reemplazar imagen (JPG) y renombrar categoría
    $imagenNueva = UploadedFile::fake()->image('running-nueva.jpg', 800, 600);

    Livewire::test(CategoryMain::class)
        ->call('edit', $running->id)
        ->set('nombre', 'Running Pro')
        ->set('imagen', $imagenNueva)
        ->call('save')
        ->assertHasNoErrors();

    $running->refresh();
    expect($running->nombre)->toBe('Running Pro');
    expect($running->imagen)->not->toBe($primeraImagen);
    Storage::disk('public')->assertMissing($primeraImagen);
    Storage::disk('public')->assertExists($running->imagen);
    $segundaImagen = $running->imagen;

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Running Pro')
        ->assertSee('storage/'.$segundaImagen, false)
        ->assertDontSee('storage/'.$primeraImagen, false);

    // 3. Eliminar imagen: el archivo se borra y el inicio usa respaldo sin errores
    Livewire::test(CategoryMain::class)
        ->call('edit', $running->id)
        ->call('quitarImagen')
        ->call('save')
        ->assertHasNoErrors();

    $running->refresh();
    expect($running->imagen)->toBeNull();
    Storage::disk('public')->assertMissing($segundaImagen);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Running Pro')
        ->assertDontSee('storage/'.$segundaImagen, false)
        ->assertSee('images/hero-zapatillas.jpg', false);
});

test('el orden de aparicion y el estado activo de categorias se reflejan automaticamente en el inicio', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $catA = Category::create(['nombre' => 'Running', 'activo' => true, 'orden' => 2]);
    $catB = Category::create(['nombre' => 'Skate', 'activo' => true, 'orden' => 1]);
    $catC = Category::create(['nombre' => 'Inactiva Test', 'activo' => false, 'orden' => 3]);

    $this->actingAs($admin);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Skate', 'Running'])
        ->assertDontSee('Inactiva Test');

    // Cambiar orden desde el panel (Running pasa a 1 y Skate pasa a 2)
    Livewire::test(CategoryMain::class)
        ->call('cambiarOrden', $catA->id, -1)
        ->call('cambiarOrden', $catB->id, 1);

    expect($catA->fresh()->orden)->toBe(1);
    expect($catB->fresh()->orden)->toBe(2);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Running', 'Skate']);

    // Desactivar Skate y activar Inactiva Test
    Livewire::test(CategoryMain::class)
        ->call('toggleActivo', $catB->id)
        ->call('toggleActivo', $catC->id);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Inactiva Test')
        ->assertDontSee('Categoría Skate');
});

test('rechaza archivos invalidos o mayores a 2 MB al guardar una categoria', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin);

    $archivoInvalido = UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf');

    Livewire::test(CategoryMain::class)
        ->call('create')
        ->set('nombre', 'Trail')
        ->set('imagen', $archivoInvalido)
        ->call('save')
        ->assertHasErrors(['imagen']);

    $imagenPesada = UploadedFile::fake()->image('pesada.jpg')->size(3000);

    Livewire::test(CategoryMain::class)
        ->call('create')
        ->set('nombre', 'Trail')
        ->set('imagen', $imagenPesada)
        ->call('save')
        ->assertHasErrors(['imagen']);

    expect(Category::where('nombre', 'Trail')->exists())->toBeFalse();
});
