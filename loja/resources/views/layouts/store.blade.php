<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')
</head>
<body class="flex min-h-screen flex-col">
<a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Pular para o conteúdo</a>

{{-- Barra superior com frases alternando --}}
@php($topbar = array_filter([setting('topbar_1'), setting('topbar_2')]))
@if ($topbar)
    <div class="bg-brand text-on-brand">
        <div class="container-store flex h-9 items-center justify-center text-xs font-medium" data-rotate>
            @foreach ($topbar as $i => $frase)
                <p data-rotate-item class="{{ $i ? 'hidden' : '' }}">{{ $frase }}</p>
            @endforeach
        </div>
    </div>
@endif

{{-- Cabeçalho --}}
<header class="sticky top-0 z-40 border-b border-gray-200 bg-white/90 backdrop-blur">
    <div class="container-store flex h-16 items-center gap-4 lg:h-20">
        <button type="button" class="btn-ghost -ml-2 p-2 lg:hidden" data-toggle="mobile-menu" aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menu">
            <x-icon name="menu" class="size-6" />
        </button>

        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="{{ setting('store_name') }} - página inicial">
            <x-logo class="h-9 lg:h-10" />
        </a>

        <form action="{{ route('catalog') }}" method="GET" role="search" class="mx-auto hidden w-full max-w-md lg:block">
            <label for="busca" class="sr-only">Buscar produtos</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-gray-400" />
                <input id="busca" name="q" value="{{ request('q') }}" placeholder="O que você está procurando?" class="input rounded-full pl-9">
            </div>
        </form>

        <nav class="ml-auto flex items-center gap-1 lg:ml-0" aria-label="Conta e carrinho">
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn-ghost hidden p-2 sm:inline-flex" title="Painel administrativo"><x-icon name="chart" /></a>
                @endif
                <a href="{{ route('account.wishlist') }}" class="btn-ghost p-2" title="Lista de desejos" aria-label="Lista de desejos"><x-icon name="heart" /></a>
                <a href="{{ route('account.orders') }}" class="btn-ghost p-2" title="Minha conta" aria-label="Minha conta"><x-icon name="user" /></a>
            @else
                <a href="{{ route('login') }}" class="btn-ghost p-2 sm:px-3" aria-label="Entrar"><x-icon name="user" /><span class="hidden sm:inline">Entrar</span></a>
            @endauth
            <a href="{{ route('cart.index') }}" class="btn-ghost relative p-2" aria-label="Carrinho, {{ $cartCount }} itens">
                <x-icon name="cart" class="size-6" />
                @if ($cartCount)
                    <span class="absolute -top-0.5 -right-0.5 grid size-5 place-items-center rounded-full bg-accent text-[10px] font-bold text-on-accent">{{ $cartCount }}</span>
                @endif
            </a>
        </nav>
    </div>

    {{-- Categorias (desktop) --}}
    @if ($menuCategories->isNotEmpty())
        <nav class="hidden border-t border-gray-100 lg:block" aria-label="Categorias">
            <ul class="container-store flex h-11 items-center gap-7 text-sm font-medium text-gray-600">
                <li><a href="{{ route('catalog') }}" class="hover:text-gray-900 {{ request()->routeIs('catalog') ? 'text-gray-900' : '' }}">Todos os produtos</a></li>
                @foreach ($menuCategories as $cat)
                    <li><a href="{{ route('category', $cat['slug']) }}" class="hover:text-gray-900 {{ request()->is('categoria/'.$cat['slug']) ? 'text-gray-900' : '' }}">{{ $cat['name'] }}</a></li>
                @endforeach
            </ul>
        </nav>
    @endif

    {{-- Menu mobile --}}
    <div id="mobile-menu" class="hidden border-t border-gray-200 bg-white lg:hidden">
        <div class="container-store space-y-4 py-4">
            <form action="{{ route('catalog') }}" method="GET" role="search">
                <input name="q" value="{{ request('q') }}" placeholder="Buscar produtos" class="input" aria-label="Buscar produtos">
            </form>
            <ul class="space-y-1 text-sm font-medium">
                <li><a href="{{ route('catalog') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Todos os produtos</a></li>
                @foreach ($menuCategories as $cat)
                    <li><a href="{{ route('category', $cat['slug']) }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">{{ $cat['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</header>

{{-- Letreiro promocional --}}
@php($promos = array_filter([setting('promo_1'), setting('promo_2')]))
@if ($promos && request()->routeIs('home'))
    <div class="marquee overflow-hidden bg-accent py-2.5 text-on-accent">
        <div class="marquee-track flex w-max gap-12 text-sm font-semibold whitespace-nowrap">
            @for ($r = 0; $r < 2; $r++)
                <div class="flex gap-12" @if ($r) aria-hidden="true" @endif>
                    @for ($k = 0; $k < 4; $k++)
                        @foreach ($promos as $p)<span>★ {{ $p }}</span>@endforeach
                    @endfor
                </div>
            @endfor
        </div>
    </div>
@endif

<main id="conteudo" class="flex-1">
    @yield('content')
</main>

{{-- Rodapé --}}
@php($contato = whatsapp_link() ?: (setting('contact_email') ? 'mailto:'.setting('contact_email') : '#'))
<footer class="mt-20 bg-[#111] text-white">
    <div class="container-store grid gap-10 pt-14 pb-10 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
        {{-- Marca --}}
        <div>
            <a href="{{ route('home') }}" class="inline-block text-3xl font-extrabold tracking-[0.12em] uppercase">
                {{ setting('store_name') }}<span class="text-[#f5b400]">.</span>
            </a>
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/70">
                {{ setting('store_mission') ?: 'Praticidade, qualidade e inovação para facilitar o seu dia a dia.' }}
            </p>
            {{-- Formas de pagamento --}}
            <ul class="mt-10 flex flex-wrap gap-1.5" aria-label="Formas de pagamento">
                <li class="grid h-6 w-10 place-items-center rounded bg-white text-[10px] font-black text-[#1a1f71] italic">VISA</li>
                <li class="grid h-6 w-10 place-items-center rounded bg-white" title="Mastercard">
                    <svg viewBox="0 0 24 15" class="h-3.5" aria-label="Mastercard"><circle cx="8" cy="7.5" r="7" fill="#eb001b"/><circle cx="16" cy="7.5" r="7" fill="#f79e1b" fill-opacity=".9"/></svg>
                </li>
                <li class="grid h-6 w-10 place-items-center rounded bg-white text-[11px] font-bold text-black">elo</li>
                <li class="grid h-6 w-10 place-items-center rounded bg-white text-[8px] font-extrabold text-[#2e77bc]">AMEX</li>
                <li class="flex h-6 w-10 items-center justify-center gap-0.5 rounded bg-white text-[9px] font-semibold text-[#32bcad]">
                    <span class="size-1.5 rotate-45 bg-[#32bcad]"></span>pix
                </li>
                <li class="flex h-6 w-10 items-center justify-center gap-px rounded bg-white text-[7px] font-bold text-black">
                    <span class="flex h-2.5 gap-px" aria-hidden="true"><span class="w-px bg-black"></span><span class="w-0.5 bg-black"></span><span class="w-px bg-black"></span></span>boleto
                </li>
            </ul>
        </div>

        {{-- Institucional --}}
        <div>
            <p class="text-[15px] font-semibold">Institucional</p>
            <ul class="mt-5 space-y-3 text-sm text-white/70">
                <li><a href="#" class="hover:text-white">Sobre nós</a></li>
                <li><a href="{{ route('catalog') }}" class="hover:text-white">Nossa loja</a></li>
                <li><a href="#" class="hover:text-white">Política de privacidade</a></li>
                <li><a href="#" class="hover:text-white">Termos de uso</a></li>
            </ul>
        </div>

        {{-- Atendimento --}}
        <div>
            <p class="text-[15px] font-semibold">Atendimento</p>
            <ul class="mt-5 space-y-3 text-sm text-white/70">
                <li><a href="{{ $contato }}" @if ($contato !== '#') target="_blank" rel="noopener" @endif class="hover:text-white">Fale conosco</a></li>
                <li><a href="#" class="hover:text-white">Dúvidas frequentes</a></li>
                <li><a href="#" class="hover:text-white">Trocas e devoluções</a></li>
                <li><a href="{{ route('account.orders') }}" class="hover:text-white">Acompanhar pedido</a></li>
            </ul>
        </div>

        {{-- Onde comprar --}}
        <div>
            <p class="text-[15px] font-semibold">Onde comprar</p>
            <ul class="mt-5 space-y-3 text-sm text-white/70">
                <li><a href="#" target="_blank" rel="noopener" class="hover:text-white">Amazon</a></li>
                <li><a href="#" target="_blank" rel="noopener" class="hover:text-white">Mercado Livre</a></li>
                <li><a href="#" target="_blank" rel="noopener" class="hover:text-white">Shopee</a></li>
                <li><a href="#" target="_blank" rel="noopener" class="hover:text-white">TikTok Shop</a></li>
            </ul>
        </div>
    </div>

    <div class="container-store">
        <div class="flex flex-col items-center justify-between gap-2 border-t border-white/15 py-8 text-xs text-white/55 sm:flex-row">
            <p>© {{ now()->year }} {{ setting('store_name') }}. Todos os direitos reservados.</p>
            <p>Uma experiência de compra simples e segura.</p>
        </div>
    </div>
</footer>

{{-- Botão flutuante do WhatsApp --}}
@if ($wa = whatsapp_link('Olá! Vim pelo site e tenho uma dúvida.'))
    <a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Falar no WhatsApp"
       class="fixed right-5 bottom-5 z-40 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">
        <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
    </a>
@endif

@include('partials.flash')
</body>
</html>
