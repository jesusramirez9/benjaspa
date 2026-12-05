<?php

namespace Database\Factories;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name('female'),
            'phone' => '519'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
            'service_label' => 'Consulta general',
            'message' => fake()->sentence(14),
            'status' => InquiryStatus::New,
        ];
    }
}
