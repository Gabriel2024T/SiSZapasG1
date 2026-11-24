<?php

use App\Livewire\ContactConfigMain;
use App\Models\User;
use App\Support\StoreContactConfig;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('solo el administrador puede editar la informacion de contacto y los cambios aparecen en la tienda', function () {
    Storage::fake('local');

    $this->get(route('contacto.admin'))
        ->assertRedirect(route('login'));

    $cliente = User::factory()->create(['is_admin' => false]);
    $this->actingAs($cliente)
        ->get(route('contacto.admin'))
        ->assertForbidden();

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)
        ->get(route('contacto.admin'))
        ->assertOk()
        ->assertSee('Información de contacto');

    Livewire::test(ContactConfigMain::class)
        ->set('whatsapp_numero', '51987654321')
        ->set('whatsapp_visible', '+51 987 654 321')
        ->set('correo', 'soporte@zapatillas.pe')
        ->set('horario', 'Todos los días de 10:00 a 21:00')
        ->set('ubicacion_titulo', 'Tienda central en Miraflores')
        ->set('ubicacion_detalle', 'Av. Larco 123, Lima.')
        ->set('ciudad_footer', 'Miraflores, Lima')
        ->set('lema_footer', 'Paso firme todos los días.')
        ->call('save')
        ->assertHasNoErrors();

    expect(StoreContactConfig::obtener()['correo'])->toBe('soporte@zapatillas.pe');

    $this->get(route('contacto'))
        ->assertOk()
        ->assertSee('+51 987 654 321')
        ->assertSee('soporte@zapatillas.pe')
        ->assertSee('Todos los días de 10:00 a 21:00')
        ->assertSee('Tienda central en Miraflores')
        ->assertSee('Miraflores, Lima')
        ->assertSee('Paso firme todos los días.');
});
