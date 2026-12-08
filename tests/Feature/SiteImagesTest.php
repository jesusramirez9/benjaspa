<?php

use App\Livewire\Staff\Images;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(fn () => seedCatalog());

it('sube, redimensiona y publica una imagen de la landing', function () {
    Storage::fake('public');

    Livewire::actingAs(User::factory()->admin()->create())
        ->test(Images::class)
        ->set('uploads.hero', UploadedFile::fake()->image('portada.png', 3200, 2400))
        ->assertHasNoErrors()
        ->assertSee('Imagen personalizada');

    $path = SiteSettings::imagePath('hero');
    expect($path)->toStartWith('site/hero-')->toEndWith('.webp');
    Storage::disk('public')->assertExists($path);

    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path));
    expect($width)->toBe(1600)->and($height)->toBe(1200);
});

it('restaura la imagen original', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $component = Livewire::actingAs($admin)->test(Images::class)
        ->set('uploads.lipo', UploadedFile::fake()->image('lipo.jpg', 800, 600));

    $path = SiteSettings::imagePath('lipo');
    $component->call('restore', 'lipo');

    Storage::disk('public')->assertMissing($path);
    expect(SiteSettings::imagePath('lipo'))->toBeNull()
        ->and(SiteSettings::imageUrl('lipo'))->toEndWith('img/lipo.webp');
});

it('rechaza archivos que no son imágenes', function () {
    Storage::fake('public');

    Livewire::actingAs(User::factory()->admin()->create())
        ->test(Images::class)
        ->set('uploads.hero', UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'))
        ->assertHasErrors('uploads.hero');

    expect(SiteSettings::imagePath('hero'))->toBeNull();
});
