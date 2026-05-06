<?php

namespace App\GraphQL\Mutations;

use App\Models\Order;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;

class OrderMutator
{
    public function __construct(private CheckoutService $checkoutService) {}

    public function checkout(): Order
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->checkoutService->checkout($user);
    }
}
