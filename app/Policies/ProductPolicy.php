<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    public function create(User $user): Response
    {
        return $user->isAdmin()
            ? Response::allow()
            : Response::deny('Only admin can create products');
    }

    public function update(User $user, Product $product): Response
    {
        return $user->isAdmin()
            ? Response::allow()
            : Response::deny('Only admin can update products');
    }

    public function delete(User $user, Product $product): Response
    {
        return $user->isAdmin()
            ? Response::allow()
            : Response::deny('Only admin can delete products');
    }
}
