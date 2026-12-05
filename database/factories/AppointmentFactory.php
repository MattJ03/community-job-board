<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;
use App\Models\User;
/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'purpose' => fake()->sentence(),
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addHour(),
            'status' => 'pending',
            'notes' => fake()->paragraph(),
        ];
    }
}
