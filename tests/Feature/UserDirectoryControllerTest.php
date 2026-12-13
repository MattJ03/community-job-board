<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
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
        Company::factory()->create();

        $response = $this->getJson('/api/usersIndex');
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'user_count' => 30,
        ]);
        
    }

    public function test_index_of_companies_returns_all_companies_test(): void {
        $user = User::factory()->create()->assignRole('admin');
        $this->actingAs($user);

        $companies = Company::factory()->count(30)->create();
        $users = User::factory()->create();

        $response = $this->getJson('/api/companiesIndex');
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'companies_count' => 30,
        ]);
    }

    public function test_non_admin_cannot_index_users(): void { 
        $user = User::factory()->create();
        $this->actingAs($user);

        $users = User::factory()->count(30)->create();

        $response = $this->getJson('/api/usersIndex');
        $response->assertStatus(403);
    }

    public function test_companies_cannot_get_users_index(): void {
        $company = Company::factory()->create();
        $this->actingAs($company);

        $users = User::factory()->count(30)->create();

        $response = $this->getJson('/api/companiesIndex');
        $response->assertStatus(403);
    }
}
