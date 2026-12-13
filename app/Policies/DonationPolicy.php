<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('donor');
    }

    public function update(User $user, Donation $d): bool
    {
        return $user->hasRole('admin') || ($d->donor_id === $user->id && $d->status === 'published');
    }

    public function delete(User $user, Donation $d): bool
    {
        return $this->update($user, $d);
    }

    /** Solo organizaciones verificadas pueden reservar. */
    public function reserve(User $user, Donation $d): bool
    {
        return $user->hasRole('organization') && $user->organization?->verified && $d->status === 'published';
    }

    public function take(User $user, Donation $d): bool
    {
        return $user->hasRole('volunteer') && $d->status === 'reserved' && $d->volunteer_id === null;
    }

    public function deliver(User $user, Donation $d): bool
    {
        return $user->hasRole('volunteer') && $d->volunteer_id === $user->id && $d->status === 'on_the_way';
    }
}
