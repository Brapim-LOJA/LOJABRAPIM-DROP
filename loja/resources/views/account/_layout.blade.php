@extends('layouts.store')

@section('content')
<div class="container-store py-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-gray-500">Olá,</p>
            <h1 class="text-2xl font-bold tracking-tight">{{ auth()->user()->name }}</h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-ghost btn-sm"><x-icon name="logout" class="size-4" /> Sair</button></form>
    </div>
    <div class="mt-8 grid gap-8 lg:grid-cols-4">
        <nav class="flex gap-1 overflow-x-auto lg:flex-col" aria-label="Minha conta">
            @foreach ([
                ['account.orders', 'receipt', 'Meus pedidos', 'account.order*'],
                ['account.wishlist', 'heart', 'Lista de desejos', 'account.wishlist'],
                ['account.settings', 'cog', 'Dados da conta', 'account.settings'],
            ] as [$route, $icon, $label, $pattern])
                <a href="{{ route($route) }}" class="flex shrink-0 items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs($pattern) ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon :name="$icon" class="size-4" /> {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="lg:col-span-3">@yield('account')</div>
    </div>
</div>
@endsection
