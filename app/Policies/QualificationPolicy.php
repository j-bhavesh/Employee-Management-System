<?php

namespace App\Policies;

use App\Models\Qualification;
use App\Models\User;

class QualificationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function update(User $user, Qualification $qualification): bool
    {
        return $user->hasRole('admin') || $qualification->user_id === $user->id;
    }

    public function delete(User $user, Qualification $qualification): bool
    {
        return $user->hasRole('admin') || $qualification->user_id === $user->id;
    }
}
