@extends('layouts.admin')
@section('title', 'Categorias')
@section('actions')<a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm"><x-icon name="plus" class="size-4" /> Nova categoria</a>@endsection
@section('content')
<div class="card overflow-x-auto">
    <table class="table-admin">
        <thead class="bg-gray-50"><tr><th>Ordem</th><th>Categoria</th><th class="text-right">Produtos</th><th>Status</th><th></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($categories as $c)
                <tr>
                    <td class="w-16 text-gray-500">{{ $c->position }}</td>
                    <td><a href="{{ route('admin.categories.edit', $c) }}" class="font-medium hover:underline">{{ $c->name }}</a><p class="text-xs text-gray-400">/categoria/{{ $c->slug }}</p></td>
                    <td class="text-right">{{ $c->products_count }}</td>
                    <td><span class="badge {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">{{ $c->is_active ? 'Ativa' : 'Oculta' }}</span></td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn-outline btn-sm">Editar</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Excluir a categoria {{ $c->name }}?" class="inline">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-red-600">Excluir</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-12 text-center text-gray-500">Nenhuma categoria.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
