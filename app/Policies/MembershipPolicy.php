<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Membership;

class MembershipPolicy
{
    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, Membership $membership)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Membership $membership)
    {
        return true;
    }

    public function delete(User $user, Membership $membership)
    {
        return true;
    }
}
