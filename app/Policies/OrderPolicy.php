<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id || $user->hasPermission('manage-orders');
    }

    public function cancel(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id && $order->canBeCancelled();
    }

    public function downloadInvoice(User $user, Order $order): bool
    {
        return $this->view($user, $order);
    }

    public function requestReturn(User $user, Order $order): bool
    {
        return (int) $order->user_id === (int) $user->id && $order->canRequestReturn();
    }
}
