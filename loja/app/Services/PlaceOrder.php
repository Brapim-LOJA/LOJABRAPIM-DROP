<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public function __construct(private Cart $cart) {}

    public function handle(array $data, ?User $user): Order
    {
        $method = PaymentMethod::from($data['payment_method']);

        return DB::transaction(function () use ($data, $user, $method) {
            $items = $this->cart->items();

            // Trava as linhas e confere o estoque de novo dentro da transação
            $products = Product::whereIn('id', $items->pluck('product.id'))->lockForUpdate()->get()->keyBy('id');
            foreach ($items as $item) {
                $fresh = $products->get($item->product->id);
                if (! $fresh || $fresh->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Estoque insuficiente para \"{$item->product->name}\". Atualize seu carrinho.",
                    ]);
                }
            }

            $order = Order::create([
                ...collect($data)->only([
                    'customer_name', 'customer_email', 'customer_phone', 'customer_document', 'zip',
                    'street', 'address_number', 'complement', 'district', 'city', 'state', 'notes',
                ])->all(),
                'state' => strtoupper($data['state']),
                'user_id' => $user?->id,
                'status' => OrderStatus::Pending,
                'payment_method' => $method,
                'subtotal' => $this->cart->subtotal(),
                'discount' => $this->cart->discount($method),
                'shipping' => $this->cart->shipping(),
                'total' => $this->cart->total($method),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product->id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'total' => $item->total,
                ]);
                $products->get($item->product->id)->decrement('stock', $item->quantity);
            }

            $this->cart->clear();

            return $order;
        });
    }
}
