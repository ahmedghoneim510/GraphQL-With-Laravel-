<?php

namespace App\GraphQL\Queries;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartQuery
{
    public function __construct(private CartService $cartService) {}

    public function __invoke(): Collection
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->cartService->getUserCart($user);
    }
}
