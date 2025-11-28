<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    public function viewAny(?User $user): bool
    {
        return (bool) $user;
    }

    public function view(?User $user, Product $product): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || true;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin() || $user->id === $product->created_by;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin() || $user->id === $product->created_by;
    }
}
