@extends('layouts.store')

@section('title', 'Pedido recebido')

@section('content')
<div class="container-store max-w-3xl py-16">
    <div class="text-center">
        <span class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-100 text-emerald-600"><x-icon name="check" class="size-8" /></span>
        <h1 class="mt-6 text-3xl font-bold tracking-tight">Obrigado, {{ Str::before($order->customer_name, ' ') }}!</h1>
        <p class="mt-2 text-gray-600">Recebemos seu pedido <strong>#{{ $order->number }}</strong>. Enviamos os detalhes para {{ $order->customer_email }}.</p>
    </div>

    @if ($order->payment_method === \App\Enums\PaymentMethod::Pix)
        <div class="card mt-10 p-6 text-center">
            <p class="text-sm font-semibold tracking-wide text-gray-500 uppercase">Pague com PIX</p>
            <p class="mt-2 text-3xl font-bold">{{ brl($order->total) }}</p>
            @if (setting('pix_key'))
                <p class="mt-4 text-sm text-gray-600">Chave PIX:</p>
                <div class="mx-auto mt-2 flex max-w-md items-center gap-2 rounded-lg bg-gray-100 p-2">
                    <code class="flex-1 truncate px-2 text-sm">{{ setting('pix_key') }}</code>
                    <button type="button" class="btn-primary btn-sm" data-copy="{{ setting('pix_key') }}">Copiar</button>
                </div>
            @endif
            <p class="mt-4 text-sm text-gray-500">Após o pagamento, envie o comprovante para agilizar a separação do pedido.</p>
        </div>
    @else
        <div class="card mt-10 p-6 text-center text-sm text-gray-600">
            Forma de pagamento: <strong>{{ $order->payment_method->label() }}</strong>. Nossa equipe vai entrar em contato pelo WhatsApp {{ $order->customer_phone }} para concluir o pagamento.
        </div>
    @endif

    @if ($wa = whatsapp_link('Olá! Acabei de fazer o pedido #'.$order->number.' no valor de '.brl($order->total).'.'))
        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn mt-4 w-full bg-[#25D366] py-3.5 text-base text-white hover:brightness-95">Enviar pedido pelo WhatsApp</a>
    @endif

    <div class="card mt-8 divide-y divide-gray-200">
        @foreach ($order->items as $item)
            <div class="flex justify-between p-4 text-sm"><span>{{ $item->quantity }}× {{ $item->name }}</span><span>{{ brl($item->total) }}</span></div>
        @endforeach
        <dl class="space-y-2 p-4 text-sm">
            <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd>{{ brl($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)<div class="flex justify-between text-emerald-700"><dt>Desconto</dt><dd>- {{ brl($order->discount) }}</dd></div>@endif
            <div class="flex justify-between"><dt class="text-gray-600">Frete</dt><dd>{{ $order->shipping > 0 ? brl($order->shipping) : 'Grátis' }}</dd></div>
            <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd>{{ brl($order->total) }}</dd></div>
        </dl>
        <div class="p-4 text-sm text-gray-600"><strong class="text-gray-900">Entrega:</strong> {{ $order->fullAddress() }}</div>
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        @auth<a href="{{ route('account.order', $order) }}" class="btn-primary">Acompanhar pedido</a>@endauth
        <a href="{{ route('catalog') }}" class="btn-outline">Continuar comprando</a>
    </div>
</div>
@endsection
