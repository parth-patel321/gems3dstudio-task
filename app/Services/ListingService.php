<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ListingService
{
    public function create(User $user, array $data): Listing
    {
        $images = $data['images'] ?? [];
        unset($data['images']);

        $data['user_id'] = $user->id;
        $data['slug'] = Listing::generateSlug($data['title']);
        $data['status'] = ListingStatus::Draft;

        $listing = Listing::create($data);

        $this->storeImages($listing, $images);

        return $listing;
    }

    public function update(Listing $listing, array $data): Listing
    {
        $images = $data['images'] ?? [];
        $deleteImages = $data['delete_images'] ?? [];
        unset($data['images'], $data['delete_images']);

        if (isset($data['title']) && $data['title'] !== $listing->title) {
            $data['slug'] = Listing::generateSlug($data['title']);
        }
        unset($data['status'], $data['rejection_reason']);

        $listing->update($data);

        $this->deleteImages($listing, $deleteImages);
        $this->storeImages($listing, $images);

        return $listing->fresh();
    }

    /** @param UploadedFile[] $images */
    protected function storeImages(Listing $listing, array $images): void
    {
        $maxSort = $listing->images()->max('sort_order') ?? 0;

        foreach ($images as $i => $image) {
            $path = $image->store('listings/' . $listing->id, 'public');
            ListingImage::create([
                'listing_id' => $listing->id,
                'path' => $path,
                'sort_order' => $maxSort + $i + 1,
            ]);
        }
    }

    protected function deleteImages(Listing $listing, array $imageIds): void
    {
        if (empty($imageIds)) return;

        $images = $listing->images()->whereIn('id', $imageIds)->get();
        foreach ($images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }

    public function submitForApproval(Listing $listing): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::PendingApproval)) {
            throw new \DomainException("Listing cannot be submitted from status: {$listing->status->value}");
        }
        $listing->update(['status' => ListingStatus::PendingApproval]);

        return $listing->fresh();
    }

    public function resubmitAfterRejection(Listing $listing): Listing
    {
        if (!$listing->status->canTransitionTo(ListingStatus::PendingApproval)) {
            throw new \DomainException("Listing must be rejected to resubmit.");
        }
        $listing->update([
            'status' => ListingStatus::PendingApproval,
            'rejection_reason' => null,
        ]);

        return $listing->fresh();
    }
}
