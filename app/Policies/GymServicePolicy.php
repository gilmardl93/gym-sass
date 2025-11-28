<?php
namespace App\Policies;

use App\Models\User;
use App\Models\GymService;

class GymServicePolicy
{
    public function viewAny(?User $user): bool
    {
        return (bool) $user;
    }

    public function view(?User $user, GymService $service): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || true;
    }

    public function update(User $user, GymService $service): bool
    {
        return $user->isAdmin() || $user->id === $service->created_by;
    }

    public function delete(User $user, GymService $service): bool
    {
        return $user->isAdmin() || $user->id === $service->created_by;
    }
}
