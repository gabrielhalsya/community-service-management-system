<?php

namespace App\Policies;

use App\Models\User;

abstract class VillageRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, object $record): bool
    {
        return $user->isActive();
    }

    public function create(User $user): bool
    {
        return $user->isActive() && $user->canManageRecords();
    }

    public function update(User $user, object $record): bool
    {
        return $user->isActive() && $user->hasRole('super_admin', 'administrator', 'operator', 'village_head');
    }

    public function delete(User $user, object $record): bool
    {
        return $user->isActive() && $user->canDeleteRecords();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isActive() && $user->canDeleteRecords();
    }

    public function restore(User $user, object $record): bool
    {
        return $user->isActive() && $user->canDeleteRecords();
    }

    public function forceDelete(User $user, object $record): bool
    {
        return $user->hasRole('super_admin');
    }
}
