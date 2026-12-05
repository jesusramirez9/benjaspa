<?php

namespace App\Policies;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->isStaff() || $appointment->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $appointment->user_id === $user->id
            && in_array($appointment->status, AppointmentStatus::upcoming(), true);
    }

    public function confirm(User $user, Appointment $appointment): bool
    {
        return $user->isStaff();
    }
}
