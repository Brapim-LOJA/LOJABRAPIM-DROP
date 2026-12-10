<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('number', 'like', '%'.$request->input('q').'%')
                ->orWhere('customer_name', 'like', '%'.$request->input('q').'%')
                ->orWhere('customer_email', 'like', '%'.$request->input('q').'%')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'statuses' => OrderStatus::cases()]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'user'), 'statuses' => OrderStatus::cases()]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'tracking_code' => ['nullable', 'string', 'max:60'],
        ]);

        $new = OrderStatus::from($data['status']);

        DB::transaction(function () use ($order, $new, $data) {
            // Devolve o estoque ao cancelar (e retira de novo se reabrir)
            if ($new === OrderStatus::Canceled && $order->status !== OrderStatus::Canceled) {
                $order->items->each(fn ($i) => $i->product?->increment('stock', $i->quantity));
            } elseif ($new !== OrderStatus::Canceled && $order->status === OrderStatus::Canceled) {
                $order->items->each(fn ($i) => $i->product?->decrement('stock', min($i->quantity, $i->product->stock)));
            }

            $order->update(['status' => $new, 'tracking_code' => array_key_exists('tracking_code', $data) ? $data['tracking_code'] : $order->tracking_code]);
        });

        return back()->with('success', 'Pedido atualizado.');
    }
}
