<?php

use App\Models\Receipt;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('muestra la landing con precios y datos de la base de datos', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Moldea tu cuerpo y')
        ->assertSee('S/ 200.00')
        ->assertSee('S/ 299.90')
        ->assertSee('949 836 018')
        ->assertSee('Elige una opción para ver tu recomendación')
        ->assertSee('Facial')
        ->assertSee('Studio Makeup · Teresa Balvin');
});

it('oculta las secciones desactivadas desde el panel', function () {
    Setting::putMany(['show_christmas_promo' => '0', 'show_makeup' => '0']);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('Especial Navidad')
        ->assertDontSee('Studio Makeup · Teresa Balvin');
});

it('muestra el login con pestañas', function () {
    $this->get('/login')->assertOk()->assertSee('Bienvenida de nuevo')->assertSee('¿Olvidaste tu contraseña?');
    $this->get('/forgot-password')->assertOk()->assertSee('Recupera tu contraseña');
});

it('muestra todas las páginas del portal de clientas', function (string $url, string $text) {
    $maria = User::query()->where('email', 'maria@correo.com')->firstOrFail();

    $this->actingAs($maria)->get($url)->assertOk()->assertSee($text);
})->with([
    ['/mi-cuenta', 'Hola, María'],
    ['/mi-cuenta/sesiones', 'Separar nueva sesión'],
    ['/mi-cuenta/progreso', 'Cintura por sesión (cm)'],
    ['/mi-cuenta/recibos', 'B001-0124'],
    ['/mi-cuenta/beneficios', 'MARIA-B7K'],
    ['/mi-cuenta/cuidados', 'Tu tratamiento'],
]);

it('muestra todas las páginas del panel', function (string $url, string $text) {
    $admin = User::query()->where('email', 'spa@benyaspa.pe')->firstOrFail();

    $this->actingAs($admin)->get($url)->assertOk()->assertSee($text);
})->with([
    ['/panel', 'Rosa Quispe'],
    ['/panel/clientas', 'Registrar sesión'],
    ['/panel/consultas', 'Lucía Torres'],
    ['/panel/precios', 'Restaurar precios originales'],
    ['/panel/imagenes', 'Portada (hero)'],
    ['/panel/contacto', 'WhatsApp principal'],
]);

it('descarga el recibo en PDF solo para su dueña o el personal', function () {
    $receipt = Receipt::query()->where('number', 'B001-0124')->firstOrFail();
    $maria = User::query()->where('email', 'maria@correo.com')->firstOrFail();
    $rosa = User::query()->where('email', 'rosa@correo.com')->firstOrFail();
    $admin = User::query()->where('email', 'spa@benyaspa.pe')->firstOrFail();

    $this->actingAs($maria)->get(route('receipts.pdf', $receipt))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($admin)->get(route('receipts.pdf', $receipt))->assertOk();
    $this->actingAs($rosa)->get(route('receipts.pdf', $receipt))->assertForbidden();
});
