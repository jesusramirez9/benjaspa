<?php

use App\Models\User;

beforeEach(fn () => seedCatalog());

it('redirige a cada rol a su área después de iniciar sesión', function (string $state, string $route) {
    $user = $state === 'client' ? client() : User::factory()->{$state}()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route($route));
})->with([
    'clienta' => ['client', 'client.dashboard'],
    'staff' => ['staff', 'panel.agenda'],
    'admin' => ['admin', 'panel.agenda'],
]);

it('pide iniciar sesión para entrar al portal y al panel', function (string $url) {
    $this->get($url)->assertRedirect('/login');
})->with(['/mi-cuenta', '/mi-cuenta/recibos', '/panel', '/panel/precios']);

it('impide que una clienta entre al panel del spa', function (string $url) {
    $this->actingAs(client())->get($url)->assertForbidden();
})->with(['/panel', '/panel/clientas', '/panel/consultas', '/panel/precios', '/panel/imagenes', '/panel/contacto']);

it('impide que el personal entre al portal de clientas', function () {
    $this->actingAs(User::factory()->staff()->create())->get('/mi-cuenta')->assertForbidden();
});

it('reserva precios, imágenes y ajustes a la administración', function (string $url) {
    $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
})->with(['/panel/precios', '/panel/imagenes', '/panel/contacto']);

it('permite al personal ver agenda, clientas y consultas', function (string $url) {
    client();
    $this->actingAs(User::factory()->staff()->create())->get($url)->assertOk();
})->with(['/panel', '/panel/clientas', '/panel/consultas']);

it('lleva a una usuaria autenticada fuera de /login', function () {
    $this->actingAs(client())->get('/login')->assertRedirect(route('client.dashboard'));
});
