<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\App;
use Tests\TestCase;
use App\Models\User;
use App\Models\Appointment;
use Carbon\Carbon;



class AppointmentControllerTest extends TestCase
{
    use RefreshDatabase;
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_book_appointment_returns_appointment(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->make([
            'user_id' => $user->id,
        ])->toArray();

        $response = $this->postJson('/api/bookAppointment', $appointment);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'appointment',
        ]);
    }

    public function test_cannot_book_appointment_as_non_user(): void {
        $appointment = Appointment::factory()->make()->toArray();

        $response = $this->postJson('/api/bookAppointment', $appointment);
        $response->assertStatus(401);
    }

    public function test_cannot_book_start_at_after_ends_at(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->make([
            'user_id' => $user->id,
            'starts_at' => Carbon::now()->addHours(5),
            'ends_at' => Carbon::now()->addHours(4),
        ])->toArray();

        $response = $this->postJson('/api/bookAppointment', $appointment);
        $response->assertStatus(422);
        $this->assertDatabaseMissing('appointments', $appointment);
    }

    public function test_ends_at_starts_at_cannot_be_same_time(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->make([
            'user_id' => $user->id,
            'starts_at' => Carbon::now()->addHours(5),
            'ends_at' => Carbon::now()->addHours(5),
        ])->toArray();

        $response = $this->postJson('/api/bookAppointment', $appointment);
        $response->assertStatus(422);
        $this->assertDatabaseMissing('appointments', $appointment);
    }
}
