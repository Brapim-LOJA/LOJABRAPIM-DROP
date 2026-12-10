@extends('account._layout')
@section('title', 'Pedido #'.$order->number)
@section('account')
<a href="{{ route('account.orders') }}" class="text-sm hover:underline">← Meus pedidos</a>
<div class="mt-3 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-xl font-semibold">Pedido #{{ $order->number }}</h2>
    <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
</div>
<p class="text-sm text-gray-500">Feito em {{ $order->created_at->format('d/m/Y \à\s H:i') }}</p>

{{-- Linha do tempo --}}
@unless ($order->status === \App\Enums\OrderStatus::Canceled)
    @php($steps = [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Paid, \App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Delivered])
    @php($current = array_search($order->status, $steps, true))
    <ol class="mt-6 grid grid-cols-4 gap-2">
        @foreach ($steps as $i => $step)
            <li>
                <div class="h-1.5 rounded-full {{ $i <= $current ? 'bg-brand' : 'bg-gray-200' }}"></div>
                <p class="mt-2 text-xs {{ $i <= $current ? 'font-semibold text-gray-900' : 'text-gray-400' }}">{{ $step->label() }}</p>
            </li>
        @endforeach
    </ol>
@endunless

@if ($order->tracking_code)
    <div class="mt-6 rounded-xl bg-indigo-50 p-4 text-sm text-indigo-900">
        Código de rastreio: <strong>{{ $order->tracking_code }}</strong>
        · <a href="https://rastreamento.correios.com.br/app/index.php" target="_blank" rel="noopener" class="underline">Rastrear nos Correios</a>
    </div>
@endif

<div class="card mt-6 divide-y divide-gray-200">
    @foreach ($order->items as $item)
        <div class="flex items-center gap-4 p-4 text-sm">
            <img src="{{ $item->product?->image_url ?? \App\Support\Media::placeholder() }}" alt="" class="size-14 rounded-lg object-cover">
            <div class="flex-1">
                @if ($item->product?->is_active)
                    <a href="{{ route('product', $item->product) }}" class="font-medium hover:underline">{{ $item->name }}</a>
                @else
                    <p class="font-medium">{{ $item->name }}</p>
                @endif
                <p class="text-gray-500">{{ $item->quantity }} × {{ brl($item->price) }}</p>
            </div>
            <p class="font-medium">{{ brl($item->total) }}</p>
        </div>
    @endforeach
    <dl class="space-y-2 p-4 text-sm">
        <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd>{{ brl($order->subtotal) }}</dd></div>
        @if ($order->discount > 0)<div class="flex justify-between text-emerald-700"><dt>Desconto</dt><dd>- {{ brl($order->discount) }}</dd></div>@endif
        <div class="flex justify-between"><dt class="text-gray-600">Frete</dt><dd>{{ $order->shipping > 0 ? brl($order->shipping) : 'Grátis' }}</dd></div>
        <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd>{{ brl($order->total) }}</dd></div>
    </dl>
</div>
<div class="mt-6 grid gap-4 sm:grid-cols-2">
    <div class="card p-4 text-sm"><p class="font-semibold">Entrega</p><p class="mt-1 text-gray-600">{{ $order->fullAddress() }}</p></div>
    <div class="card p-4 text-sm"><p class="font-semibold">Pagamento</p><p class="mt-1 text-gray-600">{{ $order->payment_method->label() }}</p></div>
</div>
@endsection
