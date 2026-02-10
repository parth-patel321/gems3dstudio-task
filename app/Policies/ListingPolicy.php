<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function view(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id || $user->isAdministrator();
    }

    public function create(User $user): bool
    {
        return $user->role->isProvider() || $user->isAdministrator();
    }

    public function update(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id;
    }

    public function submit(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id;
    }

    public function moderate(User $user, Listing $listing): bool
    {
        return $user->isAdministrator();
    }
}
