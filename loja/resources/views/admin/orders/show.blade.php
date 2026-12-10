@extends('layouts.admin')
@section('title', 'Pedido #'.$order->number)
@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-sm hover:underline">← Pedidos</a>
<div class="mt-4 grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold">Itens</h2>
                <span class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <li class="flex items-center gap-4 px-5 py-3 text-sm">
                        <img src="{{ $item->product?->image_url ?? \App\Support\Media::placeholder() }}" alt="" class="size-12 rounded-lg object-cover">
                        <div class="flex-1">
                            @if ($item->product)<a href="{{ route('admin.products.edit', $item->product) }}" class="font-medium hover:underline">{{ $item->name }}</a>@else<p class="font-medium">{{ $item->name }}</p>@endif
                            <p class="text-gray-500">{{ $item->quantity }} × {{ brl($item->price) }}</p>
                        </div>
                        <p class="font-medium">{{ brl($item->total) }}</p>
                    </li>
                @endforeach
            </ul>
            <dl class="space-y-2 border-t border-gray-200 px-5 py-4 text-sm">
                <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd>{{ brl($order->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-600">Desconto</dt><dd>- {{ brl($order->discount) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-600">Frete</dt><dd>{{ brl($order->shipping) }}</dd></div>
                <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd>{{ brl($order->total) }}</dd></div>
            </dl>
        </section>

        <section class="grid gap-6 sm:grid-cols-2">
            <div class="card p-5 text-sm">
                <h2 class="font-semibold">Cliente</h2>
                <p class="mt-3">{{ $order->customer_name }}</p>
                <p class="text-gray-600">{{ $order->customer_email }}</p>
                <p class="text-gray-600">Tel.: {{ $order->customer_phone }}</p>
                <p class="text-gray-600">CPF: {{ $order->customer_document }}</p>
                <p class="mt-2 text-xs text-gray-400">{{ $order->user ? 'Cliente cadastrado' : 'Compra sem cadastro' }}</p>
                <a href="https://wa.me/55{{ preg_replace('/\D/', '', $order->customer_phone) }}?text={{ rawurlencode('Olá, '.strtok($order->customer_name, ' ').'! Sobre o seu pedido #'.$order->number.'...') }}" target="_blank" rel="noopener" class="btn-outline btn-sm mt-3"><x-icon name="chat" class="size-4" /> Chamar no WhatsApp</a>
            </div>
            <div class="card p-5 text-sm">
                <h2 class="font-semibold">Entrega</h2>
                <p class="mt-3 text-gray-600">{{ $order->fullAddress() }}</p>
                <h2 class="mt-4 font-semibold">Pagamento</h2>
                <p class="mt-1 text-gray-600">{{ $order->payment_method->label() }}</p>
                @if ($order->notes)<h2 class="mt-4 font-semibold">Observações</h2><p class="mt-1 text-gray-600">{{ $order->notes }}</p>@endif
            </div>
        </section>
    </div>

    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card h-fit space-y-4 p-5">
        @csrf @method('PUT')
        <h2 class="font-semibold">Atualizar pedido</h2>
        <p><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></p>
        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected($order->status === $s)>{{ $s->label() }}</option>@endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">Cancelar devolve os itens ao estoque.</p>
        </div>
        <x-field name="tracking_code" label="Código de rastreio" :value="$order->tracking_code" placeholder="AA123456789BR" />
        <button class="btn-primary w-full">Salvar</button>
    </form>
</div>
@endsection
