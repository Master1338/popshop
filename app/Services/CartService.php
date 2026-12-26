<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const KEY = 'cart';

    public function all(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if ($product->stock < 1) {
            return;
        }

        $cart = $this->all();
        $current = $cart[$product->id] ?? 0;
        $cart[$product->id] = min($current + $quantity, $product->stock);

        session([self::KEY => $cart]);
    }

    public function update(Product $product, int $quantity): void
    {
        $cart = $this->all();

        if ($quantity <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($quantity, $product->stock);
        }

        session([self::KEY => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = $this->all();
        unset($cart[$product->id]);

        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->all());
    }

    public function items(): Collection
    {
        $cart = $this->all();
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function ($quantity, $id) use ($products) {
                $product = $products->get($id);

                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
            })
            ->filter();
    }

    public function total(): float
    {
        return (float) $this->items()->sum('subtotal');
    }
}