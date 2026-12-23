<?php

namespace App\Policies;

use App\Models\AuditEvent;
use App\Models\User;

class AuditEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole('super_admin', 'administrator', 'village_head');
    }

    public function view(User $user, AuditEvent $record): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, AuditEvent $record): bool
    {
        return false;
    }

    public function delete(User $user, AuditEvent $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
