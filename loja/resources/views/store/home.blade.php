@extends('layouts.store')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-gray-950 text-white">
    @if ($hero = \App\Support\Media::url(setting('hero_image')))
        <img src="{{ $hero }}" alt="" class="absolute inset-0 size-full object-cover opacity-50">
    @else
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,var(--accent),transparent_55%),radial-gradient(ellipse_at_bottom_left,var(--brand),transparent_60%)] opacity-60"></div>
    @endif
    <div class="container-store relative grid min-h-[440px] items-center py-20 lg:min-h-[540px]">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold tracking-widest text-accent uppercase">{{ setting('store_tagline') }}</p>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-balance sm:text-5xl lg:text-6xl">{{ setting('hero_title') }}</h1>
            <p class="mt-5 max-w-xl text-lg text-white/80">{{ setting('hero_subtitle') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="btn-accent px-7 py-3.5 text-base">Ver produtos</a>
                @if ($featured->isNotEmpty())
                    <a href="#destaques" class="btn border border-white/30 px-7 py-3.5 text-base text-white hover:bg-white/10">Mais vendidos</a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Benefícios --}}
<section class="border-b border-gray-200">
    <div class="container-store grid grid-cols-2 gap-6 py-8 lg:grid-cols-4">
        @foreach ([
            ['truck', 'Frete grátis', 'Acima de '.brl(setting('free_shipping_min'))],
            ['card', 'Até 12x sem juros', 'No cartão de crédito'],
            ['tag', setting('pix_discount').'% off no PIX', 'Desconto automático'],
            ['shield', 'Compra segura', 'Seus dados protegidos'],
        ] as [$icon, $titulo, $texto])
            <div class="flex items-center gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-gray-100 text-brand"><x-icon :name="$icon" /></span>
                <div>
                    <p class="text-sm font-semibold">{{ $titulo }}</p>
                    <p class="text-xs text-gray-500">{{ $texto }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Categorias --}}
@if ($categories->isNotEmpty())
<section class="container-store mt-16">
    <div class="flex items-end justify-between">
        <h2 class="text-2xl font-bold tracking-tight">Compre por categoria</h2>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold hover:underline">Ver tudo →</a>
    </div>
    @php($catCols = match (min($categories->count(), 6)) { 1, 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3', 4 => 'md:grid-cols-4', 5 => 'md:grid-cols-3 lg:grid-cols-5', default => 'md:grid-cols-3 lg:grid-cols-6' })
    <div class="mt-6 grid grid-cols-2 gap-4 {{ $catCols }}">
        @foreach ($categories as $cat)
            <a href="{{ route('category', $cat) }}" class="group relative aspect-[4/3] overflow-hidden rounded-2xl bg-gray-100 md:aspect-[4/5]">
                @if ($cat->image_url)
                    <img src="{{ $cat->image_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                    <p class="font-semibold">{{ $cat->name }}</p>
                    <p class="text-xs text-white/75">{{ $cat->products_count }} {{ Str::plural('produto', $cat->products_count) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- Destaques --}}
@if ($featured->isNotEmpty())
<section id="destaques" class="container-store mt-16 scroll-mt-28">
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Mais vendidos</h2>
            <p class="mt-1 text-sm text-gray-500">Os favoritos dos nossos clientes</p>
        </div>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold hover:underline">Ver tudo →</a>
    </div>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($featured as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endif

{{-- Faixa promocional --}}
<section class="container-store mt-16">
    <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-brand px-8 py-10 text-on-brand md:flex-row md:items-center md:px-12">
        <div>
            <p class="text-2xl font-bold">{{ setting('pix_discount') }}% de desconto pagando no PIX</p>
            <p class="mt-1 opacity-75">Aprovação imediata e o pedido sai mais rápido.</p>
        </div>
        <a href="{{ route('catalog') }}" class="btn-accent shrink-0">Aproveitar agora</a>
    </div>
</section>

{{-- Lançamentos --}}
@if ($latest->isNotEmpty())
<section class="container-store mt-16">
    <div class="flex items-end justify-between">
        <h2 class="text-2xl font-bold tracking-tight">Novidades</h2>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold hover:underline">Ver tudo →</a>
    </div>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($latest as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endif

{{-- Depoimentos (carrossel automático, pausa com o mouse) --}}
@if ($testimonials->isNotEmpty())
<section class="mt-20 bg-gray-50 py-16">
    <div class="container-store" data-carousel>
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight">Quem compra, recomenda</h2>
                <p class="mt-1 text-sm text-gray-500">Avaliações reais de clientes</p>
            </div>
            <div class="hidden gap-2 sm:flex">
                <button type="button" data-carousel-prev class="btn-outline p-2.5" aria-label="Anterior"><x-icon name="chevron-left" class="size-4" /></button>
                <button type="button" data-carousel-next class="btn-outline p-2.5" aria-label="Próximo"><x-icon name="chevron-right" class="size-4" /></button>
            </div>
        </div>
        <div class="mt-8 overflow-hidden">
            <div data-carousel-track class="-mx-2 flex transition-transform duration-500 ease-out">
                @foreach ($testimonials as $t)
                    <div data-carousel-slide class="w-full shrink-0 px-2 sm:w-1/2 lg:w-1/3">
                        <figure class="card flex h-full flex-col p-6">
                            <x-stars :rating="$t->rating" />
                            <blockquote class="mt-4 flex-1 text-gray-700">“{{ $t->text }}”</blockquote>
                            <figcaption class="mt-5 flex items-center gap-3">
                                <span class="grid size-10 place-items-center rounded-full bg-brand text-sm font-bold text-on-brand">{{ mb_substr($t->name, 0, 1) }}</span>
                                <span>
                                    <span class="block text-sm font-semibold">{{ $t->name }}</span>
                                    @if ($t->city)<span class="block text-xs text-gray-500">{{ $t->city }}</span>@endif
                                </span>
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </div>
        <div data-carousel-dots class="mt-6 flex justify-center gap-2"></div>
    </div>
</section>
@endif
@endsection
