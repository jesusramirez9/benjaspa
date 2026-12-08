<?php

use App\Livewire\Staff\ContactSettings;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

beforeEach(fn () => seedCatalog());

it('incluye metadatos SEO, Open Graph y datos estructurados en la landing', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<meta name="description"', false)
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('property="og:image" content="'.asset('img/og-cover.jpg').'"', false)
        ->assertSee('"@type":"DaySpa"', false)
        ->assertDontSee('noindex', false);
});

it('no indexa el portal ni el login', function () {
    $this->get('/login')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
});

it('publica el sitemap y el robots.txt', function () {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('privacy'), false)
        ->assertSee(route('complaints.create'), false);

    // Fuera de producción no se indexa nada.
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');

    app()->detectEnvironment(fn () => 'production');
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /panel')->assertSee('Sitemap: '.route('sitemap'));
});

it('muestra la política de privacidad con los datos legales', function () {
    Setting::putMany(['business_name' => 'Benja Spa E.I.R.L.', 'ruc' => '20123456789', 'legal_email' => 'datos@benjaspa.pe']);

    $this->get('/politica-de-privacidad')
        ->assertOk()
        ->assertSee('Política de privacidad')
        ->assertSee('Ley N.º 29733')
        ->assertSee('Benja Spa E.I.R.L.')
        ->assertSee('datos@benjaspa.pe');
});

it('muestra el pie con el libro de reclamaciones y solo las redes configuradas', function () {
    $this->get('/')->assertSee(route('complaints.create'), false)->assertDontSee('aria-label="Instagram de Benja Spa"', false);

    Setting::putMany(['instagram_url' => 'https://www.instagram.com/benjaspa', 'ruc' => '20123456789']);

    $this->get('/')
        ->assertSee('href="https://www.instagram.com/benjaspa"', false)
        ->assertDontSee('aria-label="Facebook de Benja Spa"', false)
        ->assertSee('RUC 20123456789');
});

it('muestra una página 404 propia', function () {
    $this->get('/no-existe')
        ->assertNotFound()
        ->assertSee('Esta página se tomó un día de spa')
        ->assertSee('Volver al inicio');
});

it('guarda redes sociales y datos legales desde el panel', function () {
    Livewire::actingAs(User::factory()->admin()->create())
        ->test(ContactSettings::class)
        ->set('form.instagram_url', 'https://www.instagram.com/benjaspa')
        ->set('form.ruc', '20123456789')
        ->set('form.legal_email', 'reclamos@benjaspa.pe')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::query()->where('key', 'ruc')->value('value'))->toBe('20123456789');
});

it('rechaza un RUC o una red social inválidos', function () {
    Livewire::actingAs(User::factory()->admin()->create())
        ->test(ContactSettings::class)
        ->set('form.instagram_url', 'instagram benjaspa')
        ->set('form.ruc', '123')
        ->call('save')
        ->assertHasErrors(['form.instagram_url', 'form.ruc']);
});
