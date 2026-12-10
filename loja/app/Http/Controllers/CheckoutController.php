<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Notifications\OrderPlaced;
use Illuminate\Support\Facades\Notification;
use App\Services\Cart;
use App\Services\PlaceOrder;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Cart $cart)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        return view('store.checkout', [
            'cart' => $cart,
            'methods' => PaymentMethod::cases(),
            'user' => auth()->user(),
        ]);
    }

    public function store(CheckoutRequest $request, Cart $cart, PlaceOrder $placeOrder)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        $order = $placeOrder->handle($request->validated(), $request->user());

        try {
            Notification::route('mail', $order->customer_email)->notify(new OrderPlaced($order));
        } catch (\Throwable $e) {
            report($e); // Falha no e-mail não pode derrubar o pedido
        }

        // Permite ver a página de obrigado mesmo sem login
        $request->session()->push('placed_orders', $order->id);

        return redirect()->route('checkout.thanks', $order);
    }

    public function thanks(Request $request, Order $order)
    {
        $allowed = in_array($order->id, $request->session()->get('placed_orders', []), true)
            || ($request->user() && $request->user()->id === $order->user_id);

        abort_unless($allowed, 404);

        return view('store.thanks', ['order' => $order->load('items')]);
    }
}
