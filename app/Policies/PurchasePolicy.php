<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Purchase;
use Illuminate\Auth\Access\Response;

class PurchasePolicy
{
    public function view(User $user, Purchase $purchase): Response
    {
        return $user->id === $purchase->user_id || $user->isAdmin()
            ? Response::allow()
            : Response::deny('You can only view your own purchases');
    }
}
