<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * @throws ValidationException
     */
    public function checkout(User $user): Order
    {
        return DB::transaction(function () use ($user): Order {
            $cartItems = CartItem::query()
                ->whereBelongsTo($user)
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $total = 0.0;
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                if ($product->stock < $cartItem->qty) {
                    throw ValidationException::withMessages([
                        'stock' => "Product {$product->id} is out of stock for requested quantity.",
                    ]);
                }

                $lineTotal = round((float) $product->price * $cartItem->qty, 2);
                $total = round($total + $lineTotal, 2);
            }

            $order = Order::query()->create([
                'user_id' => $user->id,
                'total' => number_format($total, 2, '.', ''),
            ]);

            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $cartItem->qty,
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $cartItem->qty);
            }

            CartItem::query()->whereBelongsTo($user)->delete();

            return $order->load(['orderItems.product.category']);
        });
    }
}
