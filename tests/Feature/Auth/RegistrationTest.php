<?php

use App\Enums\Role;
use App\Models\ClientProfile;
use App\Models\Coupon;
use App\Models\User;

beforeEach(fn () => seedCatalog());

it('muestra el formulario de registro', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Únete a Club Benya')
        ->assertSee('Crear mi cuenta');
});

it('registra una clienta con perfil, código de referido y cupón BENYA10', function () {
    $response = $this->post('/register', [
        'name' => 'Lucía Torres',
        'email' => 'Lucia@Correo.com',
        'phone' => '955 111 222',
        'password' => 'secreto123',
    ]);

    $response->assertRedirect(route('client.dashboard'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'lucia@correo.com')->firstOrFail();

    expect($user->role)->toBe(Role::Client)
        ->and($user->phone)->toBe('51955111222');

    $profile = $user->profile;
    expect($profile)->toBeInstanceOf(ClientProfile::class)
        ->and($profile->stamps)->toBe(0)
        ->and($profile->reminders_enabled)->toBeTrue()
        ->and($profile->referral_code)->toMatch('/^LUCIA-[A-Z0-9]{3}$/');

    $coupon = Coupon::query()->where('user_id', $user->id)->sole();
    expect($coupon->code)->toBe('BENYA10')
        ->and($coupon->used_at)->toBeNull();
});

it('acredita el referido a ambas clientas', function () {
    $referrer = client(['referral_code' => 'MARIA-B7K']);

    $this->post('/register', [
        'name' => 'Ana Ruiz',
        'email' => 'ana@correo.com',
        'phone' => '912345678',
        'password' => 'secreto123',
        'referral_code' => 'maria-b7k',
    ])->assertRedirect(route('client.dashboard'));

    $ana = User::query()->where('email', 'ana@correo.com')->firstOrFail();

    expect($referrer->profile->fresh()->referrals_count)->toBe(1)
        ->and($ana->profile->referred_by)->toBe($referrer->id)
        ->and(Coupon::query()->where('user_id', $referrer->id)->where('discount_type', 'session')->count())->toBe(1)
        ->and(Coupon::query()->where('user_id', $ana->id)->where('discount_type', 'session')->count())->toBe(1);
});

it('valida los datos de registro con mensajes en español', function () {
    $this->post('/register', [
        'name' => '',
        'email' => 'no-es-correo',
        'phone' => '12345',
        'password' => 'corta',
        'referral_code' => 'NO-EXISTE',
    ])->assertSessionHasErrors([
        'name' => 'Escribe tu nombre y apellido.',
        'email' => 'Escribe un correo válido.',
        'phone' => 'El WhatsApp debe tener 9 dígitos y empezar con 9.',
        'password' => 'La contraseña debe tener al menos 8 caracteres.',
        'referral_code' => 'El código de referido no es válido.',
    ]);

    $this->assertGuest();
});

it('genera códigos de referido únicos', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/register', [
            'name' => 'María Pérez',
            'email' => "maria{$i}@correo.com",
            'phone' => '98765432'.$i,
            'password' => 'secreto123',
        ]);
        auth()->logout();
    }

    $codes = ClientProfile::query()->pluck('referral_code');
    expect($codes)->toHaveCount(5)->and($codes->unique())->toHaveCount(5);
});
