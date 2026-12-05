<?php

namespace App\Policies;

use App\Models\Receipt;
use App\Models\User;

class ReceiptPolicy
{
    public function view(User $user, Receipt $receipt): bool
    {
        return $user->isStaff() || $receipt->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }
}
