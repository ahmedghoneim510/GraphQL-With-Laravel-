<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getUserCart(User $user): Collection
    {
        return $user->cartItems()
            ->with(['product.category'])
            ->latest('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $input
     *
     * @throws ValidationException
     */
    public function addToCart(User $user, array $input): CartItem
    {
        $validated = Validator::make($input, [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ])->validate();

        /** @var CartItem $cartItem */
        $cartItem = CartItem::query()->firstOrNew([
            'user_id' => $user->id,
            'product_id' => $validated['product_id'],
        ]);

        $cartItem->qty = ($cartItem->exists ? $cartItem->qty : 0) + (int) $validated['qty'];
        $cartItem->save();

        return $cartItem->load(['product.category']);
    }

    /**
     * @throws ValidationException
     */
    public function updateCartItem(User $user, int $cartItemId, int $qty): CartItem
    {
        Validator::make([
            'cart_item_id' => $cartItemId,
            'qty' => $qty,
        ], [
            'cart_item_id' => ['required', 'integer', 'exists:cart_items,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ])->validate();

        $cartItem = CartItem::query()
            ->whereBelongsTo($user)
            ->whereKey($cartItemId)
            ->firstOrFail();

        $cartItem->update([
            'qty' => $qty,
        ]);

        return $cartItem->load(['product.category']);
    }

    public function removeCartItem(User $user, int $cartItemId): bool
    {
        return (bool) CartItem::query()
            ->whereBelongsTo($user)
            ->whereKey($cartItemId)
            ->delete();
    }
}
