<?php
namespace App\Policies;

use App\Models\User;
use App\Models\District;

class DistrictPolicy
{
    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, District $district)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, District $district)
    {
        return true;
    }

    public function delete(User $user, District $district)
    {
        return true;
    }
}
