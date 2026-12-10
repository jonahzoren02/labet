<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Seller;
use App\Models\User;

class SellerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function view(User $user, Seller $seller): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('seller') && $user->seller_id !== null && $seller->id === $user->seller_id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Seller $seller): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Seller $seller): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
