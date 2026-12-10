@extends('account._layout')
@section('title', 'Lista de desejos')
@section('account')
<h2 class="text-lg font-semibold">Lista de desejos</h2>
@if ($products->isEmpty())
    <div class="card mt-4 p-10 text-center">
        <x-icon name="heart" class="mx-auto size-10 text-gray-300" />
        <p class="mt-3 font-medium">Sua lista está vazia.</p>
        <p class="mt-1 text-sm text-gray-500">Toque no coração na página de um produto para salvá-lo aqui.</p>
        <a href="{{ route('catalog') }}" class="btn-primary mt-5">Ver produtos</a>
    </div>
@else
    <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3">
        @foreach ($products as $product)
            <div>
                <x-product-card :product="$product" />
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}" class="mt-2">
                    @csrf
                    <button class="w-full text-center text-xs text-gray-500 hover:text-red-600">Remover da lista</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
