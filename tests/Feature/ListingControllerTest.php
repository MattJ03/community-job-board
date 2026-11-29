<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Listing;
use Database\Factories\UserFactory;
use App\Models\User;

class ListingControllerTest extends TestCase
{
 use RefreshDatabase;
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_index_listings_returns_listings(): void {
        $listings = Listing::factory()->count(3)->create();
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->getJson('/api/listingsIndex');
        $response->assertStatus(200);
        $response->assertJsonStructure(['listings']);
    }

    public function test_listings_index_returns_listings_as_company_user(): void {
        $listings = Listing::factory()->count(3)->create();
        $company = Company::factory()->create();
        $this->actingAs($company);

        $response = $this->getJson('/api/listingsIndex');
        $response->assertStatus(200);
        $response->assertJsonStructure(['listings']);
    }

    public function test_listings_index_returns_logged_in(): void {
        $listings = Listing::factory()->count(3)->create();


        $response = $this->getJson('/api/listingsIndex');
        $response->assertStatus(401);
    }

    public function test_show_listings_returns_listing(): void {
        $listing = Listing::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->getJson('api/showListing/' . $listing->id);
        $response->assertStatus(200);
    }

    public function test_cannot_show_listing_when_unauthenticated(): void {
        $listing = Listing::factory()->create();

        $response = $this->getJson('api/showListing/' . $listing->id);
        $response->assertStatus(401);
    }

    public function test_store_listing_adds_to_database(): void {
        $company = Company::factory()->create();
        $this->actingAs($company);

        $listingData = Listing::factory()->make()->toArray();
        $response = $this->postJson('/api/storeListing', $listingData);
        $response->assertStatus(201);
        $this->assertDatabaseHas('listings', [
            'company_id' => $company->id,
        ]);
    }

    public function test_non_company_accounts_cannot_create_listings(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $listingData = Listing::factory()->make()->toArray();
        $response = $this->postJson('/api/storeListing', $listingData);
        $response->assertStatus(500);
        $this->assertDatabaseMissing('listings',
        ['company_id' => $user->id]);

    }

    public function test_update_listing_returns_listing(): void {
        $company = Company::factory()->create();
        $this->actingAs($company);

        $listing = Listing::factory()->create(['company_id' => $company->id]);

        $updatedListing = Listing::factory()->make(['company_id' => $company->id])->toArray();

        $response = $this->putJson('/api/updateListing/' . $listing->id, $updatedListing);
        $response->assertStatus(200);

    }

    public function test_delete_listing_deletes_listing(): void {
        $company = Company::factory()->create();
        $this->actingAs($company);
        $listing = Listing::factory()->create(['company_id' => $company->id]);

        $response = $this->deleteJson('/api/deleteListing/' . $listing->id);
        $response->assertStatus(200);
    }

    public function test_user_cannot_delete_listing(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $listing = Listing::factory()->create();
        $response = $this->deleteJson('/api/deleteListing/' . $listing->id);
        $response->assertStatus(500);
    }

    public function test_company_cannot_delete_listing_of_other_company(): void {
        $company = Company::factory()->create();
        $this->actingAs($company);
        $company2 = Company::factory()->create();

        $listing = Listing::factory()->create(['company_id' => $company2->id]);

        $response = $this->deleteJson('/api/deleteListing/' . $listing->id);
        $response->assertStatus(403);
    }

    public function test_company_listings_only_returns_listings_by_same_company(): void {
        $user = User::factory()->create();
        $this->actingAs($user);
        $company = Company::factory()->create();

        Listing::factory()->count(2)->create([
            'company_id' => $company->id,
            'status' => 'online',
        ]);

        $response = $this->getJson('/api/companyListings?companyId=' . $company->id);
        $response->assertStatus(200);
    }

    public function test_company_listings_doesnt_return_other_companies_listings(): void {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company1 = Company::factory()->create();
        $company2 = Company::factory()->create();

        $listings1 = Listing::factory()->count(2)->create([
            'company_id' => $company1->id,
            'status' => 'open',
        ]);

        $listings2 = Listing::factory()->count(2)->create([
            'company_id' => $company2->id,
            'status' => 'open',
        ]);

        $response = $this->getJson('/api/companyListings?companyId=' . $company1->id);
        $response->assertStatus(200);
        $response->assertJsonCount(2, 'listings.data');
    }

}
