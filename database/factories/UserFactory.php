<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\ClientProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName('female').' '.fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '519'.fake()->numerify('########'),
            'role' => Role::Client,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function staff(): static
    {
        return $this->state(fn () => ['role' => Role::Staff]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => Role::Admin]);
    }

    /**
     * Clienta con perfil de Club Benya.
     *
     * @param  array<string, mixed>  $profile
     */
    public function client(array $profile = []): static
    {
        return $this->state(fn () => ['role' => Role::Client])
            ->afterCreating(function (User $user) use ($profile): void {
                ClientProfile::factory()->for($user)->create($profile);
            });
    }
}
