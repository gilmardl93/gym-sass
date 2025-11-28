<?php
namespace App\Policies;

use App\Models\User;
use App\Models\CustomerMembership;

class CustomerMembershipPolicy
{
    public function viewAny(?User $user): bool
    {
        return (bool) $user;
    }

    public function view(?User $user, CustomerMembership $cm): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || true;
    }

    public function update(User $user, CustomerMembership $cm): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, CustomerMembership $cm): bool
    {
        return $user->isAdmin();
    }
}
