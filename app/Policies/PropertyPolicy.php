<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Property $property): bool
    {
        return $user->isAdmin() || $user->id === $property->user_id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Advertiser;
    }

    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }

    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}