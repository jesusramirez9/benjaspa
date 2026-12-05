<?php

namespace Database\Seeders;

use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            SettingSeeder::class,
            ContentSeeder::class,
            UserSeeder::class,
        ]);

        SiteSettings::flush();
    }
}
