@extends('layouts.store')

@section('title', $product->name)
@section('description', $product->short_description ?? Str::limit(strip_tags($product->description), 155))
@section('og_image', $product->image_url)

@section('content')
<div class="container-store py-10">
    <nav class="text-xs text-gray-500" aria-label="Você está em">
        <a href="{{ route('home') }}" class="hover:underline">Início</a> /
        @if ($product->category)
            <a href="{{ route('category', $product->category) }}" class="hover:underline">{{ $product->category->name }}</a> /
        @endif
        <span class="text-gray-800">{{ $product->name }}</span>
    </nav>

    <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-16">
        {{-- Galeria --}}
        <div data-gallery>
            <div class="aspect-square overflow-hidden rounded-3xl bg-gray-100">
                <img data-gallery-main src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="size-full object-cover">
            </div>
            @if (count($product->images) > 1)
                <div class="mt-4 grid grid-cols-5 gap-3">
                    @foreach ($product->images as $i => $img)
                        <button type="button" data-gallery-thumb="{{ $img }}" class="aspect-square overflow-hidden rounded-xl bg-gray-100 {{ $i === 0 ? 'ring-2 ring-brand' : '' }}" aria-label="Ver imagem {{ $i + 1 }}">
                            <img src="{{ $img }}" alt="" loading="lazy" class="size-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Informações --}}
        <div>
            @if ($product->category)
                <a href="{{ route('category', $product->category) }}" class="text-xs font-semibold tracking-wide text-gray-500 uppercase hover:underline">{{ $product->category->name }}</a>
            @endif
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-balance">{{ $product->name }}</h1>
            @if ($product->sku)<p class="mt-1 text-xs text-gray-400">Cód. {{ $product->sku }}</p>@endif

            <div class="mt-6 flex items-end gap-3">
                <x-price :product="$product" size="lg" />
                @if ($product->isOnSale())
                    <span class="badge mb-6 bg-accent text-on-accent">-{{ $product->discountPercent() }}%</span>
                @endif
            </div>
            <p class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-700">
                <x-icon name="tag" class="size-4" />
                {{ brl($product->price * (1 - setting('pix_discount') / 100)) }} no PIX ({{ setting('pix_discount') }}% off)
            </p>

            @if ($product->short_description)
                <p class="mt-6 leading-relaxed text-gray-600">{{ $product->short_description }}</p>
            @endif

            @if ($product->inStock())
                <form method="POST" action="{{ route('cart.store') }}" class="mt-8 space-y-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex gap-3">
                        <div data-qty class="flex items-center rounded-lg border border-gray-300">
                            <button type="button" data-qty-minus class="px-3 py-3 text-gray-600 hover:text-gray-900" aria-label="Diminuir"><x-icon name="minus" class="size-4" /></button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ min(99, $product->stock) }}" class="w-12 [appearance:textfield] border-0 text-center text-sm font-semibold focus:outline-none [&::-webkit-inner-spin-button]:appearance-none" aria-label="Quantidade">
                            <button type="button" data-qty-plus class="px-3 py-3 text-gray-600 hover:text-gray-900" aria-label="Aumentar"><x-icon name="plus" class="size-4" /></button>
                        </div>
                        <button class="btn-primary flex-1"><x-icon name="cart" /> Adicionar ao carrinho</button>
                    </div>
                    <button name="buy_now" value="1" class="btn-accent w-full py-3.5 text-base">Comprar agora</button>
                </form>
                @if ($product->stock <= 5)
                    <p class="mt-3 text-sm font-medium text-amber-700">Restam apenas {{ $product->stock }} unidades!</p>
                @endif
            @else
                <div class="mt-8 rounded-xl bg-gray-100 p-4 text-sm text-gray-700">
                    Produto esgotado no momento.
                    @if ($wa = whatsapp_link('Olá! Quero ser avisado quando o produto "'.$product->name.'" voltar ao estoque.'))
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="font-semibold underline">Avise-me pelo WhatsApp</a>
                    @endif
                </div>
            @endif

            @auth
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}" class="mt-3">
                    @csrf
                    <button class="btn-ghost w-full">
                        <x-icon name="heart" class="size-5 {{ $inWishlist ? 'fill-red-500 text-red-500' : '' }}" />
                        {{ $inWishlist ? 'Na sua lista de desejos' : 'Adicionar à lista de desejos' }}
                    </button>
                </form>
            @endauth

            <ul class="mt-8 space-y-3 border-t border-gray-200 pt-6 text-sm text-gray-600">
                <li class="flex gap-3"><x-icon name="truck" class="size-5 shrink-0 text-gray-400" /> Frete grátis acima de {{ brl(setting('free_shipping_min')) }}. Abaixo disso, {{ brl(setting('shipping_flat')) }}.</li>
                <li class="flex gap-3"><x-icon name="refresh" class="size-5 shrink-0 text-gray-400" /> 7 dias para troca ou devolução.</li>
                <li class="flex gap-3"><x-icon name="shield" class="size-5 shrink-0 text-gray-400" /> Compra protegida do pedido à entrega.</li>
            </ul>
        </div>
    </div>

    @if ($product->description)
        <section class="mt-16 max-w-3xl">
            <h2 class="text-xl font-bold">Descrição</h2>
            <div class="prose-store mt-4">{!! nl2br(e($product->description)) !!}</div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="mt-20">
            <h2 class="text-2xl font-bold tracking-tight">Você também pode gostar</h2>
            <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>

{{-- Dados estruturados para o Google --}}
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->name,
    'image' => $product->images,
    'description' => $product->short_description,
    'sku' => $product->sku,
    'offers' => [
        '@type' => 'Offer',
        'priceCurrency' => 'BRL',
        'price' => (string) $product->price,
        'availability' => $product->inStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'url' => route('product', $product),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
@endsection
