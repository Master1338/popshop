<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(private CartService $cart)
    {
    }

    public function create(User $user, array $data): Order
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            throw new RuntimeException('Корзина пуста.');
        }

        return DB::transaction(function () use ($user, $data, $items) {
            $order = Order::create([
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'comment' => $data['comment'] ?? null,
                'total' => 0,
                'status' => 'new',
                'payment_method' => 'cod',
            ]);

            $total = 0;

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item['product']->id);

                if (! $product || ! $product->is_active || $product->stock < $item['quantity']) {
                    throw new RuntimeException(
                        'Недостаточно товара «' . $item['product']->name . '» на складе.'
                    );
                }

                $product->decrement('stock', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                ]);

                $total += $product->price * $item['quantity'];
            }

            $order->update(['total' => $total]);
            $this->cart->clear();

            return $order;
        });
    }
}