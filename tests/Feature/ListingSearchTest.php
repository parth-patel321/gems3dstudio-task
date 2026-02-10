<?php

namespace Tests\Feature;

use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_search_page_shows_only_approved_listings(): void
    {
        $approved = Listing::factory()->create(['status' => ListingStatus::Approved, 'title' => 'Visible Listing']);
        Listing::factory()->create(['status' => ListingStatus::Draft, 'title' => 'Hidden Draft']);
        Listing::factory()->create(['status' => ListingStatus::PendingApproval, 'title' => 'Hidden Pending']);

        $response = $this->get(route('listings.index'));

        $response->assertOk();
        $response->assertSee('Visible Listing');
        $response->assertDontSee('Hidden Draft');
        $response->assertDontSee('Hidden Pending');
    }

    public function test_listing_detail_page_returns_404_for_non_approved(): void
    {
        $draft = Listing::factory()->create(['status' => ListingStatus::Draft]);

        $response = $this->get(route('listings.show', $draft));

        $response->assertNotFound();
    }
}
