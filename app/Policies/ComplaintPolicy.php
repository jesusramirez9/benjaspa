<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Complaint $complaint): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Complaint $complaint): bool
    {
        return $user->isStaff();
    }
}
