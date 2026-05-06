<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::factory(6)->create();

        $products = collect();
        foreach ($categories as $category) {
            $categoryProducts = Product::factory(fake()->numberBetween(8, 15))
                ->for($category)
                ->create();

            $products = $products->merge($categoryProducts);
        }

        $users = User::factory(10)->create();

        foreach ($users as $user) {
            $selectedProducts = $products->random(fake()->numberBetween(2, 5));

            foreach ($selectedProducts as $product) {
                CartItem::factory()
                    ->for($user)
                    ->for($product)
                    ->create();
            }

            $ordersCount = fake()->numberBetween(1, 3);
            for ($i = 0; $i < $ordersCount; $i++) {
                $order = Order::factory()->for($user)->create(['total' => 0]);
                $orderProducts = $products->random(fake()->numberBetween(1, 4));

                $total = 0.0;
                foreach ($orderProducts as $orderProduct) {
                    $qty = fake()->numberBetween(1, 3);
                    $price = (float) $orderProduct->price;

                    OrderItem::factory()
                        ->for($order)
                        ->for($orderProduct, 'product')
                        ->create([
                            'qty' => $qty,
                            'price' => $price,
                        ]);

                    $lineTotal = round($price * $qty, 2);
                    $total = round($total + $lineTotal, 2);
                }

                $order->update(['total' => number_format($total, 2, '.', '')]);
            }
        }
    }
}
