<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index()
    {
        return view('store.cart', ['cart' => $this->cart]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);

        if (! $product->inStock()) {
            return back()->with('error', 'Produto esgotado no momento.');
        }

        $this->cart->add($product, $data['quantity'] ?? 1);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return back()->with('success', "\"{$product->name}\" foi adicionado ao carrinho.")->with('cart_added', true);
    }

    public function update(Request $request, int $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $this->cart->update($product, $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function destroy(int $product)
    {
        $this->cart->remove($product);

        return redirect()->route('cart.index')->with('success', 'Item removido do carrinho.');
    }
}
