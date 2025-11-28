<?php
namespace App\Policies;

use App\Models\User;
use App\Models\ClassEnrollment;

class ClassEnrollmentPolicy
{
    public function viewAny(?User $user): bool
    {
        return (bool) $user;
    }

    public function view(?User $user, ClassEnrollment $ce): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || true;
    }

    public function update(User $user, ClassEnrollment $ce): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, ClassEnrollment $ce): bool
    {
        return $user->isAdmin();
    }
}
