<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Listing;

class EnquiryService
{
    public function create(Listing $listing, array $data): Enquiry
    {
        return Enquiry::create([
            'listing_id' => $listing->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'enquiry_token' => Enquiry::generateToken(),
        ]);
    }

    /**
     * Check if an enquiry with the same token was already submitted.
     * Used for double-submit protection: store token in session after submit.
     */
    public function wasRecentlySubmitted(string $token): bool
    {
        return Enquiry::where('enquiry_token', $token)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();
    }
}
