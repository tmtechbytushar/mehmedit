<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Admin;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User|Admin $user): bool
    {
        return true;
    }

    public function view(User|Admin $user, Order $order): bool
    {
        return $user instanceof Admin || $order->user_id === $user->id;
    }

    public function pay(User|Admin $user, Order $order): bool
    {
        return $user instanceof User
            && $order->user_id === $user->id
            && $order->status === OrderStatus::Pending;
    }

    public function create(User|Admin $user): bool
    {
        return true;
    }

    public function update(User|Admin $user, Order $order): bool
    {
        return $user instanceof Admin;
    }

    /** Orders are financial records: cancel them, never delete them. */
    public function delete(User|Admin $user, Order $order): bool
    {
        return false;
    }

    public function deleteAny(User|Admin $user): bool
    {
        return false;
    }
}
