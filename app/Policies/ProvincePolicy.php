<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Province;

class ProvincePolicy
{
    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, Province $province)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Province $province)
    {
        return true;
    }

    public function delete(User $user, Province $province)
    {
        return true;
    }
}
