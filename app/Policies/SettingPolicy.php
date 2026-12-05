<?php

namespace App\Policies;

use App\Models\User;

class SettingPolicy
{
    /**
     * Imágenes, teléfonos, ubicación y horarios: solo administración.
     */
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }
}
