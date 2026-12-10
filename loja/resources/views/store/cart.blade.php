@extends('layouts.store')

@section('title', 'Carrinho')

@section('content')
<div class="container-store py-10">
    <h1 class="text-3xl font-bold tracking-tight">Seu carrinho</h1>

    @if ($cart->isEmpty())
        <div class="py-24 text-center">
            <x-icon name="cart" class="mx-auto size-12 text-gray-300" />
            <p class="mt-4 text-lg font-semibold">Seu carrinho está vazio</p>
            <p class="mt-1 text-sm text-gray-500">Que tal dar uma olhada nos nossos produtos?</p>
            <a href="{{ route('catalog') }}" class="btn-primary mt-6">Continuar comprando</a>
        </div>
    @else
        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($falta = $cart->missingForFreeShipping())
                    @php($pct = min(100, $cart->subtotal() / max(1, setting('free_shipping_min')) * 100))
                    <div class="mb-6 rounded-xl bg-gray-50 p-4">
                        <p class="text-sm">Faltam <strong>{{ brl($falta) }}</strong> para você ganhar <strong>frete grátis</strong>.</p>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200"><div class="h-full rounded-full bg-accent" style="width: {{ $pct }}%"></div></div>
                    </div>
                @else
                    <div class="mb-6 flex items-center gap-2 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                        <x-icon name="truck" /> Parabéns! Você ganhou frete grátis.
                    </div>
                @endif

                <ul class="divide-y divide-gray-200 border-y border-gray-200">
                    @foreach ($cart->items() as $item)
                        <li class="flex gap-4 py-6">
                            <a href="{{ route('product', $item->product) }}" class="size-24 shrink-0 overflow-hidden rounded-xl bg-gray-100 sm:size-28">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="size-full object-cover">
                            </a>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between gap-4">
                                    <div>
                                        <a href="{{ route('product', $item->product) }}" class="font-medium hover:underline">{{ $item->product->name }}</a>
                                        <p class="mt-1 text-sm text-gray-500">{{ brl($item->product->price) }} cada</p>
                                    </div>
                                    <p class="font-semibold">{{ brl($item->total) }}</p>
                                </div>
                                <div class="mt-auto flex items-center justify-between pt-3">
                                    <form method="POST" action="{{ route('cart.update', $item->product->id) }}">
                                        @csrf @method('PATCH')
                                        <div data-qty data-qty-submit class="flex items-center rounded-lg border border-gray-300">
                                            <button type="button" data-qty-minus class="px-2.5 py-2 text-gray-600" aria-label="Diminuir"><x-icon name="minus" class="size-4" /></button>
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ min(99, $item->product->stock) }}" class="w-10 [appearance:textfield] border-0 text-center text-sm font-semibold focus:outline-none [&::-webkit-inner-spin-button]:appearance-none" aria-label="Quantidade">
                                            <button type="button" data-qty-plus class="px-2.5 py-2 text-gray-600" aria-label="Aumentar"><x-icon name="plus" class="size-4" /></button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('cart.destroy', $item->product->id) }}">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-red-600"><x-icon name="trash" class="size-4" /> Remover</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('catalog') }}" class="mt-6 inline-block text-sm font-semibold hover:underline">← Continuar comprando</a>
            </div>

            <aside class="h-fit rounded-2xl bg-gray-50 p-6 lg:sticky lg:top-32">
                <h2 class="text-lg font-semibold">Resumo do pedido</h2>
                <dl class="mt-6 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd>{{ brl($cart->subtotal()) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Frete</dt><dd>{{ $cart->shipping() ? brl($cart->shipping()) : 'Grátis' }}</dd></div>
                    <div class="flex justify-between border-t border-gray-200 pt-3 text-base font-semibold"><dt>Total</dt><dd>{{ brl($cart->total()) }}</dd></div>
                    <div class="flex justify-between text-emerald-700"><dt>No PIX ({{ setting('pix_discount') }}% off)</dt><dd class="font-semibold">{{ brl($cart->total(\App\Enums\PaymentMethod::Pix)) }}</dd></div>
                </dl>
                <a href="{{ route('checkout.show') }}" class="btn-accent mt-6 w-full py-3.5 text-base">Finalizar compra</a>
                <p class="mt-4 flex items-center justify-center gap-1.5 text-xs text-gray-500"><x-icon name="shield" class="size-4" /> Pagamento 100% seguro</p>
            </aside>
        </div>
    @endif
</div>
@endsection
