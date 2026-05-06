<?php

namespace App\GraphQL\Queries;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class OrderQuery
{
    public function __invoke(): Collection
    {
        /** @var User $user */
        $user = Auth::user();

        return Order::query()
            ->whereBelongsTo($user)
            ->with(['orderItems.product.category'])
            ->latest('id')
            ->get();
    }
}
