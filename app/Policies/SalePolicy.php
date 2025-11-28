<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Sale;

class SalePolicy
{
    public function viewAny(?User $user): bool
    {
        return (bool) $user;
    }

    public function view(?User $user, Sale $sale): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || true;
    }

    public function update(User $user, Sale $sale): bool
    {
        return $user->isAdmin() || $user->id === $sale->user_id;
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $user->isAdmin() || $user->id === $sale->user_id;
    }
}
