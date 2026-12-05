<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Ver la ficha de una clienta: el personal o la propia clienta.
     */
    public function view(User $user, User $client): bool
    {
        return $user->isStaff() || $user->id === $client->id;
    }

    /**
     * Registrar sesiones y vender paquetes.
     */
    public function manageClient(User $user, User $client): bool
    {
        return $user->isStaff() && $client->isClient();
    }
}
