@extends('layouts.admin')
@section('title', 'Produtos')
@section('actions')<a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm"><x-icon name="plus" class="size-4" /> Novo produto</a>@endsection
@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-3">
    <input name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou SKU" class="input max-w-xs">
    <select name="categoria" class="input max-w-xs" onchange="this.form.submit()">
        <option value="">Todas as categorias</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('categoria') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn-outline">Buscar</button>
</form>
<div class="card overflow-x-auto">
    <table class="table-admin">
        <thead class="bg-gray-50"><tr><th>Produto</th><th>Categoria</th><th class="text-right">Preço</th><th class="text-right">Estoque</th><th>Status</th><th></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($products as $p)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $p->image_url }}" alt="" class="size-10 rounded-lg object-cover">
                            <div>
                                <a href="{{ route('admin.products.edit', $p) }}" class="font-medium hover:underline">{{ $p->name }}</a>
                                @if ($p->sku)<p class="text-xs text-gray-400">{{ $p->sku }}</p>@endif
                            </div>
                        </div>
                    </td>
                    <td class="text-gray-600">{{ $p->category?->name ?? '—' }}</td>
                    <td class="text-right">{{ brl($p->price) }}</td>
                    <td class="text-right {{ $p->stock <= 5 ? 'font-semibold text-amber-700' : '' }}">{{ $p->stock }}</td>
                    <td>
                        <span class="badge {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">{{ $p->is_active ? 'Ativo' : 'Oculto' }}</span>
                        @if ($p->is_featured)<span class="badge bg-amber-100 text-amber-800">Destaque</span>@endif
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('product', $p) }}" target="_blank" class="btn-ghost btn-sm" title="Ver na loja"><x-icon name="external" class="size-4" /></a>
                        <a href="{{ route('admin.products.edit', $p) }}" class="btn-outline btn-sm">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-12 text-center text-gray-500">Nenhum produto encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
