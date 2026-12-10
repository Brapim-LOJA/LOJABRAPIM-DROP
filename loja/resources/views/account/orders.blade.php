@extends('account._layout')
@section('title', 'Meus pedidos')
@section('account')
<h2 class="text-lg font-semibold">Meus pedidos</h2>
@if ($orders->isEmpty())
    <div class="card mt-4 p-10 text-center">
        <x-icon name="box" class="mx-auto size-10 text-gray-300" />
        <p class="mt-3 font-medium">Você ainda não fez nenhum pedido.</p>
        <a href="{{ route('catalog') }}" class="btn-primary mt-5">Começar a comprar</a>
    </div>
@else
    <div class="mt-4 space-y-3">
        @foreach ($orders as $order)
            <a href="{{ route('account.order', $order) }}" class="card flex flex-wrap items-center justify-between gap-4 p-5 transition hover:border-gray-400">
                <div>
                    <p class="font-semibold">Pedido #{{ $order->number }}</p>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }} · {{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</p>
                </div>
                <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
                <p class="font-semibold">{{ brl($order->total) }}</p>
            </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
