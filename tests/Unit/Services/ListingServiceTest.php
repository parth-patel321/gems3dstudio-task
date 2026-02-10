<?php

namespace Tests\Unit\Services;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use App\Services\ListingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingServiceTest extends TestCase
{
    use RefreshDatabase;

    private ListingService $service;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ListingService();
        $this->user = User::factory()->create();
    }

    public function test_create_sets_draft_status(): void
    {
        $category = \App\Models\Category::factory()->create();
        $city = \App\Models\City::factory()->create();

        $listing = $this->service->create($this->user, [
            'title' => 'Test Listing',
            'description' => 'Description',
            'category_id' => $category->id,
            'city_id' => $city->id,
            'pricing_model' => 'hourly',
            'price' => 50,
        ]);

        $this->assertSame(ListingStatus::Draft, $listing->status);
        $this->assertSame($this->user->id, $listing->user_id);
    }

    public function test_submit_for_approval_transitions_draft_to_pending(): void
    {
        $listing = Listing::factory()->create([
            'user_id' => $this->user->id,
            'status' => ListingStatus::Draft,
        ]);

        $this->service->submitForApproval($listing);

        $this->assertSame(ListingStatus::PendingApproval, $listing->fresh()->status);
    }

    public function test_submit_for_approval_throws_for_invalid_transition(): void
    {
        $listing = Listing::factory()->create([
            'user_id' => $this->user->id,
            'status' => ListingStatus::Approved,
        ]);

        $this->expectException(\DomainException::class);
        $this->service->submitForApproval($listing);
    }

    public function test_resubmit_clears_rejection_reason(): void
    {
        $listing = Listing::factory()->create([
            'user_id' => $this->user->id,
            'status' => ListingStatus::Rejected,
            'rejection_reason' => 'Bad content',
        ]);

        $this->service->resubmitAfterRejection($listing);

        $listing->refresh();
        $this->assertSame(ListingStatus::PendingApproval, $listing->status);
        $this->assertNull($listing->rejection_reason);
    }
}
