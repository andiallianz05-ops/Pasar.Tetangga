<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Product $product): bool
    {
        if ($product->isPublished()) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isAdmin() || ($user->id === $product->umkm?->user_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isPenjual();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin() || ($user->id === $product->umkm?->user_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin() || ($user->id === $product->umkm?->user_id);
    }

    /**
     * Determine whether the user can moderate the model (approve/reject).
     */
    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}
