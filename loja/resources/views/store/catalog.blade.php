@extends('layouts.store')

@section('title', $category?->name ?? (request('q') ? 'Busca: '.request('q') : 'Todos os produtos'))
@section('description', $category?->description ?? setting('store_mission'))

@section('content')
<div class="container-store py-10">
    <nav class="text-xs text-gray-500" aria-label="Você está em">
        <a href="{{ route('home') }}" class="hover:underline">Início</a> /
        @if ($category)
            <a href="{{ route('catalog') }}" class="hover:underline">Produtos</a> / <span class="text-gray-800">{{ $category->name }}</span>
        @else
            <span class="text-gray-800">Produtos</span>
        @endif
    </nav>

    <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">
                @if (request('q')) Resultados para “{{ request('q') }}” @else {{ $category?->name ?? 'Todos os produtos' }} @endif
            </h1>
            @if ($category?->description)<p class="mt-2 max-w-2xl text-gray-600">{{ $category->description }}</p>@endif
            <p class="mt-1 text-sm text-gray-500">{{ $products->total() }} {{ Str::plural('produto', $products->total()) }}</p>
        </div>
    </div>

    <form method="GET" class="mt-6 flex flex-wrap items-end gap-3 border-y border-gray-200 py-4">
        @if (request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
        <div>
            <label for="min" class="label text-xs">Preço mín.</label>
            <input id="min" name="min" type="number" min="0" step="1" value="{{ request('min') }}" placeholder="R$" class="input w-28">
        </div>
        <div>
            <label for="max" class="label text-xs">Preço máx.</label>
            <input id="max" name="max" type="number" min="0" step="1" value="{{ request('max') }}" placeholder="R$" class="input w-28">
        </div>
        <div>
            <label for="ordem" class="label text-xs">Ordenar por</label>
            <select id="ordem" name="ordem" class="input w-48" onchange="this.form.submit()">
                @foreach (['relevancia' => 'Relevância', 'menor-preco' => 'Menor preço', 'maior-preco' => 'Maior preço', 'nome' => 'Nome (A-Z)'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('ordem', 'relevancia') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-primary">Filtrar</button>
        @if (request()->hasAny(['min', 'max', 'ordem']))
            <a href="{{ url()->current() }}{{ request('q') ? '?q='.urlencode(request('q')) : '' }}" class="btn-ghost">Limpar</a>
        @endif
    </form>

    @if ($products->isEmpty())
        <div class="py-24 text-center">
            <x-icon name="search" class="mx-auto size-10 text-gray-300" />
            <p class="mt-4 text-lg font-semibold">Nenhum produto encontrado</p>
            <p class="mt-1 text-sm text-gray-500">Tente outros termos ou remova os filtros.</p>
            <a href="{{ route('catalog') }}" class="btn-primary mt-6">Ver todos os produtos</a>
        </div>
    @else
        <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-12">{{ $products->links() }}</div>
    @endif
</div>
@endsection
