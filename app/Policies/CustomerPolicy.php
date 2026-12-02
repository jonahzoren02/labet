<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }
}
