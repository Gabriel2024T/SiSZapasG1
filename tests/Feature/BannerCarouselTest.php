<?php

use App\Livewire\BannerMain;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('only administrators can access the banners management module', function () {
    $this->get(route('banners'))->assertRedirect(route('login'));

    $cliente = User::factory()->create(['is_admin' => false]);
    $this->actingAs($cliente)
        ->get(route('banners'))
        ->assertForbidden();

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)
        ->get(route('banners'))
        ->assertOk()
        ->assertSee('Banners');
});

test('admin can create, edit, reorder, toggle, and delete banners with images and destination links', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $marca = Brand::create(['nombre' => 'Nike', 'activo' => true]);
    $categoria = Category::create(['nombre' => 'Running', 'activo' => true]);
    $producto = Product::create([
        'brand_id' => $marca->id,
        'category_id' => $categoria->id,
        'nombre' => 'Nike Pegasus 41',
        'sku' => 'NK-PEG41',
        'precio' => 459.90,
        'activo' => true,
    ]);

    $this->actingAs($admin);

    // 1. Crear banner 1 con destino a Marca Nike
    $img1 = UploadedFile::fake()->image('campana-nike.jpg', 1200, 500);
    Livewire::test(BannerMain::class)
        ->call('create')
        ->set('titulo', 'Campaña Nike 2026')
        ->set('subtitulo', 'Nuevos lanzamientos exclusivos')
        ->set('texto_boton', 'Ver Nike')
        ->set('destino_tipo', 'marca')
        ->set('destino_valor', 'Nike')
        ->set('orden', 1)
        ->set('duracion_segundos', 6)
        ->set('imagen', $img1)
        ->call('save')
        ->assertHasNoErrors();

    $banner1 = Banner::where('titulo', 'Campaña Nike 2026')->first();
    expect($banner1)->not->toBeNull();
    Storage::disk('public')->assertExists($banner1->imagen);
    expect($banner1->destinoUrl())->toContain('marca=Nike');

    // 2. Crear banner 2 con destino a Producto específico
    $img2 = UploadedFile::fake()->image('lanzamiento-pegasus.jpg', 1200, 500);
    Livewire::test(BannerMain::class)
        ->call('create')
        ->set('titulo', 'Nuevo Pegasus 41')
        ->set('texto_boton', 'Comprar ahora')
        ->set('destino_tipo', 'producto')
        ->set('destino_valor', (string) $producto->id)
        ->set('orden', 2)
        ->set('duracion_segundos', 5)
        ->set('imagen', $img2)
        ->call('save')
        ->assertHasNoErrors();

    $banner2 = Banner::where('titulo', 'Nuevo Pegasus 41')->first();
    expect($banner2->destinoUrl())->toEndWith('/tienda/'.$producto->id);

    // Verificar carrusel en la página de inicio con flechas, indicadores y ambos banners
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('id="heroCarousel"', false)
        ->assertSee('id="heroPrev"', false)
        ->assertSee('id="heroNext"', false)
        ->assertSee('id="heroDots"', false)
        ->assertSee('Campaña Nike 2026')
        ->assertSee('Nuevo Pegasus 41')
        ->assertSee('data-duration="6"', false)
        ->assertSee('Ver Nike');

    // 3. Editar banner 1 (cambiar imagen, título y destino a Ofertas)
    $rutaAnterior = $banner1->imagen;
    $imgNueva = UploadedFile::fake()->image('ofertas-nike.jpg', 1200, 500);

    Livewire::test(BannerMain::class)
        ->call('edit', $banner1->id)
        ->set('titulo', 'Semana de Ofertas')
        ->set('destino_tipo', 'ofertas')
        ->set('imagen', $imgNueva)
        ->call('save')
        ->assertHasNoErrors();

    $banner1->refresh();
    expect($banner1->titulo)->toBe('Semana de Ofertas');
    expect($banner1->destinoUrl())->toBe(route('ofertas'));
    Storage::disk('public')->assertMissing($rutaAnterior);
    Storage::disk('public')->assertExists($banner1->imagen);

    // 4. Desactivar banner 1 -> deja de aparecer en Inicio
    Livewire::test(BannerMain::class)->call('toggleActivo', $banner1->id);
    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Semana de Ofertas')
        ->assertSee('Nuevo Pegasus 41');

    // 5. Eliminar ambos banners -> muestra presentación alternativa sin errores
    $rutaImg1 = $banner1->imagen;
    $rutaImg2 = $banner2->imagen;
    Livewire::test(BannerMain::class)
        ->call('delete', $banner1->id)
        ->call('delete', $banner2->id);

    Storage::disk('public')->assertMissing($rutaImg1);
    Storage::disk('public')->assertMissing($rutaImg2);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('hero-fallback', false)
        ->assertDontSee('id="heroCarousel"', false);
});

test('banners respect campaign start and end dates and all destination types resolve properly', function () {
    $vigente = Banner::create([
        'titulo' => 'Campaña Activa',
        'imagen' => 'banners/activa.jpg',
        'destino_tipo' => 'categoria',
        'destino_valor' => 'Running',
        'orden' => 1,
        'duracion_segundos' => 5,
        'activo' => true,
        'fecha_inicio' => now()->subDay(),
        'fecha_fin' => now()->addDay(),
    ]);

    $futuro = Banner::create([
        'titulo' => 'Campaña Futura',
        'imagen' => 'banners/futura.jpg',
        'destino_tipo' => 'personalizado',
        'destino_valor' => '/contacto',
        'orden' => 2,
        'duracion_segundos' => 5,
        'activo' => true,
        'fecha_inicio' => now()->addDays(2),
    ]);

    $vencido = Banner::create([
        'titulo' => 'Campaña Vencida',
        'imagen' => 'banners/vencida.jpg',
        'destino_tipo' => 'catalogo',
        'orden' => 3,
        'duracion_segundos' => 5,
        'activo' => true,
        'fecha_fin' => now()->subHour(),
    ]);

    expect($vigente->estadoVigencia())->toBe('Vigente');
    expect($futuro->estadoVigencia())->toBe('Programado');
    expect($vencido->estadoVigencia())->toBe('Finalizado');
    expect($vigente->destinoUrl())->toContain('categoria=Running');
    expect($futuro->destinoUrl())->toBe('/contacto');
    expect($vencido->destinoUrl())->toBe(route('tienda'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Campaña Activa')
        ->assertDontSee('Campaña Futura')
        ->assertDontSee('Campaña Vencida');
});
