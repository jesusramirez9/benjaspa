<?php

namespace Database\Factories;

use App\Models\ClientProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClientProfile>
 */
class ClientProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'stamps' => 0,
            'referral_code' => 'CLIENTA-'.Str::upper(Str::random(5)),
            'referrals_count' => 0,
            'reminders_enabled' => true,
        ];
    }
}
