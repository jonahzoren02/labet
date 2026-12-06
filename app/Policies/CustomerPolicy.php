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
        return $user->hasRole('admin')
            || ($user->hasRole('seller') && $user->seller_id !== null && $customer->seller_id === $user->seller_id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('seller') && $user->seller_id !== null);
    }

    public function update(User $user, Customer $customer): bool
    {
        return $this->view($user, $customer);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $this->view($user, $customer);
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole(['admin', 'seller']);
    }
}
