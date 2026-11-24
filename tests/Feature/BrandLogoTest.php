<?php

use App\Livewire\BrandMain;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('admin can upload, replace, and delete a brand logo and public page reflects changes automatically', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $nike = Brand::create(['nombre' => 'Nike', 'activo' => true]);

    $this->actingAs($admin);

    // 1. Subir logo inicial
    $logoInicial = UploadedFile::fake()->image('nike-logo.png', 200, 100);

    Livewire::test(BrandMain::class)
        ->call('edit', $nike->id)
        ->set('logo', $logoInicial)
        ->call('save')
        ->assertHasNoErrors();

    $nike->refresh();
    expect($nike->logo)->not->toBeNull();
    Storage::disk('public')->assertExists($nike->logo);

    $primerLogo = $nike->logo;

    // La página pública de marcas muestra automáticamente el nuevo logo
    $this->get(route('tienda.marcas'))
        ->assertOk()
        ->assertSee('storage/'.$primerLogo, false);

    // 2. Cambiar el logo existente
    $logoNuevo = UploadedFile::fake()->image('nike-nuevo.png', 200, 100);

    Livewire::test(BrandMain::class)
        ->call('edit', $nike->id)
        ->set('logo', $logoNuevo)
        ->call('save')
        ->assertHasNoErrors();

    $nike->refresh();
    expect($nike->logo)->not->toBe($primerLogo);
    Storage::disk('public')->assertMissing($primerLogo);
    Storage::disk('public')->assertExists($nike->logo);

    $segundoLogo = $nike->logo;

    $this->get(route('tienda.marcas'))
        ->assertOk()
        ->assertSee('storage/'.$segundoLogo, false);

    // 3. Eliminar el logo
    Livewire::test(BrandMain::class)
        ->call('edit', $nike->id)
        ->call('quitarLogo')
        ->call('save')
        ->assertHasNoErrors();

    $nike->refresh();
    expect($nike->logo)->toBeNull();
    Storage::disk('public')->assertMissing($segundoLogo);

    $this->get(route('tienda.marcas'))
        ->assertOk()
        ->assertDontSee('storage/'.$segundoLogo, false);
});
