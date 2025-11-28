<?php
namespace App\Policies;

use App\Models\User;
use App\Models\State;

class StatePolicy
{
    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, State $state)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, State $state)
    {
        return true;
    }

    public function delete(User $user, State $state)
    {
        return true;
    }
}
