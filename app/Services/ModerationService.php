<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\ModerationNote;
use App\Models\User;

class ModerationService
{
    public function approve(Listing $listing, User $admin, ?string $note = null): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::Approved)) {
            throw new \DomainException("Listing cannot be approved from status: {$listing->status->value}");
        }
        $listing->update([
            'status' => ListingStatus::Approved,
            'rejection_reason' => null,
        ]);
        if ($note) {
            $this->addNote($listing, $admin, $note);
        }

        return $listing->fresh();
    }

    public function reject(Listing $listing, User $admin, string $reason, ?string $note = null): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::Rejected)) {
            throw new \DomainException("Listing cannot be rejected from status: {$listing->status->value}");
        }
        $listing->update([
            'status' => ListingStatus::Rejected,
            'rejection_reason' => $reason,
        ]);
        if ($note) {
            $this->addNote($listing, $admin, $note);
        }

        return $listing->fresh();
    }

    public function suspend(Listing $listing, User $admin, ?string $note = null): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::Suspended)) {
            throw new \DomainException("Listing cannot be suspended from status: {$listing->status->value}");
        }
        $listing->update(['status' => ListingStatus::Suspended]);
        if ($note) {
            $this->addNote($listing, $admin, $note);
        }

        return $listing->fresh();
    }

    public function unsuspend(Listing $listing, User $admin, ?string $note = null): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::Approved)) {
            throw new \DomainException("Listing cannot be reactivated from status: {$listing->status->value}");
        }
        $listing->update(['status' => ListingStatus::Approved]);
        if ($note) {
            $this->addNote($listing, $admin, $note);
        }

        return $listing->fresh();
    }

    public function addNote(Listing $listing, User $admin, string $note): ModerationNote
    {
        return ModerationNote::create([
            'listing_id' => $listing->id,
            'user_id' => $admin->id,
            'note' => $note,
        ]);
    }
}
