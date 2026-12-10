@extends('layouts.admin')
@section('title', 'Visão geral')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Faturamento no mês', brl($revenueMonth), 'Pedidos pagos, enviados e entregues'],
        ['Pedidos no mês', $ordersMonth, 'Pagos desde o dia 1º'],
        ['Aguardando pagamento', $pendingOrders, 'Precisam de acompanhamento'],
        ['Clientes cadastrados', $customers, 'Contas criadas na loja'],
    ] as [$label, $value, $hint])
        <div class="card p-5">
            <p class="text-sm text-gray-500">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight">{{ $value }}</p>
            <p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>
        </div>
    @endforeach
</div>

<div class="mt-8 grid gap-8 xl:grid-cols-3">
    <section class="card overflow-hidden xl:col-span-2">
        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold">Últimos pedidos</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium hover:underline">Ver todos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium hover:underline">#{{ $order->number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                            <td class="text-right font-medium">{{ brl($order->total) }}</td>
                            <td class="text-right text-gray-500">{{ $order->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td class="py-10 text-center text-gray-500">Nenhum pedido ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card overflow-hidden">
        <div class="border-b border-gray-200 px-5 py-4"><h2 class="font-semibold">Estoque baixo</h2></div>
        <ul class="divide-y divide-gray-100">
            @forelse ($lowStock as $p)
                <li class="flex items-center gap-3 px-5 py-3 text-sm">
                    <img src="{{ $p->image_url }}" alt="" class="size-9 rounded-lg object-cover">
                    <a href="{{ route('admin.products.edit', $p) }}" class="flex-1 truncate hover:underline">{{ $p->name }}</a>
                    <span class="badge {{ $p->stock ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800' }}">{{ $p->stock }} un.</span>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-gray-500">Tudo certo com o estoque.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
