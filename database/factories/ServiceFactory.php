<?php

namespace Database\Factories;

use App\Enums\ServiceCategory;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Tratamiento '.fake()->unique()->word();

        return [
            'key' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'name' => $name,
            'label' => $name,
            'category' => ServiceCategory::Corporal,
            'sessions' => 10,
            'price' => 299,
            'is_package' => true,
            'is_active' => true,
            'sort' => 0,
        ];
    }

    public function single(): static
    {
        return $this->state(fn () => ['sessions' => 1, 'is_package' => false, 'category' => ServiceCategory::Facial]);
    }
}
