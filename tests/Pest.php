<?php

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Unit');

/**
 * Siembra servicios y ajustes de la landing.
 */
function seedCatalog(): void
{
    test()->seed([ServiceSeeder::class, SettingSeeder::class]);
}

function service(string $key): Service
{
    return Service::query()->where('key', $key)->firstOrFail();
}

/**
 * @param  array<string, mixed>  $profile
 */
function client(array $profile = []): User
{
    return User::factory()->client($profile)->create()->load('profile');
}
