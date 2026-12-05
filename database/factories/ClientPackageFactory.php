<?php

namespace Database\Factories;

use App\Models\ClientPackage;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientPackage>
 */
class ClientPackageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'service_id' => Service::factory(),
            'total_sessions' => 10,
            'used_sessions' => 0,
            'price_paid' => 299,
            'purchased_at' => today(),
        ];
    }
}
