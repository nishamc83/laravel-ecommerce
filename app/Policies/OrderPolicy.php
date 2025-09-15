<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the order.
     */
    public function view(User $user, Order $order): bool
    {
        // Allow if the user owns the order OR is admin
        return $user->id === $order->user_id || $user->role === 'admin';
    }

    /**
     * (Optional) Add other checks like update, delete, etc.
     */
}
