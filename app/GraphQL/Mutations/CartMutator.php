<?php

namespace App\GraphQL\Mutations;

use App\Models\CartItem;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;

class CartMutator
{
    public function __construct(private CartService $cartService) {}

    /**
     * @param  array<string, mixed>  $args
     */
    public function addToCart($_, array $args): CartItem
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->cartService->addToCart($user, $args);
    }

    /**
     * @param  array<string, mixed>  $args
     */
    public function updateCartItem($_, array $args): CartItem
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->cartService->updateCartItem(
            $user,
            (int) $args['cart_item_id'],
            (int) $args['qty'],
        );
    }

    /**
     * @param  array<string, mixed>  $args
     */
    public function removeFromCart($_, array $args): bool
    {
        /** @var User $user */
        $user = Auth::user();

        return $this->cartService->removeCartItem($user, (int) $args['cart_item_id']);
    }
}
