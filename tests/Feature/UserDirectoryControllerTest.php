<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Database\Seeders\RolesAndPermissionSeeder;

class UserDirectoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

    }
    protected function setUp(): void {
        Parent::setUp();
        $this->seed(RolesAndPermissionSeeder::class);
    }

    public function test_index_users_returns_all_users(): void {
        $user = User::factory()->create()->assignRole('admin');
        $this->actingAs($user);
        User::factory()->count(30)->create();

        $response = $this->getJson('/api/usersIndex');
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'user_count' => 30,
        ]);
        
    }
}
