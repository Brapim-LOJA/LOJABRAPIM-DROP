@extends('layouts.admin')
@section('title', 'Pedidos')
@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-3">
    <input name="q" value="{{ request('q') }}" placeholder="Nº do pedido, nome ou e-mail" class="input max-w-xs">
    <select name="status" class="input max-w-xs" onchange="this.form.submit()">
        <option value="">Todos os status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
    </select>
    <button class="btn-outline">Buscar</button>
</form>
<div class="card overflow-x-auto">
    <table class="table-admin">
        <thead class="bg-gray-50"><tr><th>Pedido</th><th>Data</th><th>Cliente</th><th>Pagamento</th><th>Status</th><th class="text-right">Total</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($orders as $o)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $o) }}" class="font-medium hover:underline">#{{ $o->number }}</a><p class="text-xs text-gray-400">{{ $o->items_count }} {{ Str::plural('item', $o->items_count) }}</p></td>
                    <td class="text-gray-600">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $o->customer_name }}<p class="text-xs text-gray-400">{{ $o->customer_email }}</p></td>
                    <td class="text-gray-600">{{ $o->payment_method->label() }}</td>
                    <td><span class="badge {{ $o->status->badge() }}">{{ $o->status->label() }}</span></td>
                    <td class="text-right font-medium">{{ brl($o->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-12 text-center text-gray-500">Nenhum pedido encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
