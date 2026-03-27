<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->hasRole('admin') || $leaveRequest->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('employee');
    }

    public function update(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, LeaveRequest $leaveRequest): bool
    {
        return $leaveRequest->user_id === $user->id && $leaveRequest->status === LeaveRequest::STATUS_PENDING;
    }
}
