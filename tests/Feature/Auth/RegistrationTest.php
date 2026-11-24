<?php

use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register as customers and return to the store', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'cliente@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'is_admin' => true, // debe ser ignorado
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('tienda'));

    $this->assertAuthenticated();

    $user = User::where('email', 'cliente@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->is_admin)->toBeFalse();
});
