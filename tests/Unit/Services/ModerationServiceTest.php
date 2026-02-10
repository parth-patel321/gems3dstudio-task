<?php

namespace Tests\Unit\Services;

use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Models\Listing;
use App\Models\User;
use App\Services\ModerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationServiceTest extends TestCase
{
    use RefreshDatabase;

    private ModerationService $service;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ModerationService();
        $this->admin = User::factory()->create(['role' => UserRole::Administrator]);
    }

    public function test_approve_transitions_pending_to_approved(): void
    {
        $listing = Listing::factory()->create([
            'status' => ListingStatus::PendingApproval,
        ]);

        $this->service->approve($listing, $this->admin);

        $this->assertSame(ListingStatus::Approved, $listing->fresh()->status);
    }

    public function test_reject_transitions_pending_to_rejected_with_reason(): void
    {
        $listing = Listing::factory()->create([
            'status' => ListingStatus::PendingApproval,
        ]);

        $this->service->reject($listing, $this->admin, 'Content violates guidelines');

        $listing->refresh();
        $this->assertSame(ListingStatus::Rejected, $listing->status);
        $this->assertSame('Content violates guidelines', $listing->rejection_reason);
    }

    public function test_suspend_transitions_approved_to_suspended(): void
    {
        $listing = Listing::factory()->create([
            'status' => ListingStatus::Approved,
        ]);

        $this->service->suspend($listing, $this->admin);

        $this->assertSame(ListingStatus::Suspended, $listing->fresh()->status);
    }

    public function test_approve_throws_for_invalid_transition(): void
    {
        $listing = Listing::factory()->create([
            'status' => ListingStatus::Draft,
        ]);

        $this->expectException(\DomainException::class);
        $this->service->approve($listing, $this->admin);
    }
}
