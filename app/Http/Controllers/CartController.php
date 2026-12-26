<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index()
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Product $product)
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Товара нет в наличии.');
        }

        $this->cart->add($product);

        return back()->with('success', 'Товар «' . $product->name . '» добавлен в корзину.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($product, $data['quantity']);

        return back();
    }

    public function remove(Product $product)
    {
        $this->cart->remove($product);

        return back()->with('success', 'Товар удалён из корзины.');
    }
}