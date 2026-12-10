<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')
    <meta name="robots" content="noindex">
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
    <aside id="admin-nav" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-gray-950 text-gray-300 lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex h-16 items-center gap-3 px-6 text-sm text-white">
            <x-logo class="h-7" invert /> <span class="rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-semibold tracking-wide uppercase">Admin</span>
        </a>
        <nav class="flex-1 space-y-1 px-3 py-4 text-sm">
            @foreach ([
                ['admin.dashboard', 'chart', 'Visão geral', 'admin.dashboard'],
                ['admin.orders.index', 'receipt', 'Pedidos', 'admin.orders.*'],
                ['admin.products.index', 'box', 'Produtos', 'admin.products.*'],
                ['admin.categories.index', 'tag', 'Categorias', 'admin.categories.*'],
                ['admin.testimonials.index', 'star', 'Depoimentos', 'admin.testimonials.*'],
                ['admin.settings.edit', 'cog', 'Configurações', 'admin.settings.*'],
            ] as [$route, $icon, $label, $pattern])
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium {{ request()->routeIs($pattern) ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$icon" class="size-5" /> {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="space-y-1 border-t border-white/10 p-3 text-sm">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5 hover:text-white"><x-icon name="external" /> Ver loja</a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5 hover:text-white"><x-icon name="logout" /> Sair</button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1 lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-8">
            <button type="button" class="btn-ghost -ml-2 p-2 lg:hidden" data-toggle="admin-nav" aria-label="Menu"><x-icon name="menu" class="size-6" /></button>
            <h1 class="text-lg font-semibold">@yield('title')</h1>
            <div class="ml-auto">@yield('actions')</div>
        </header>
        <main class="p-4 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">Corrija os campos destacados abaixo.</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@include('partials.flash')
</body>
</html>
