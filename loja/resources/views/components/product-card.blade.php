@props(['product'])
<article class="group relative flex flex-col">
    <a href="{{ route('product', $product) }}" class="relative block aspect-square overflow-hidden rounded-2xl bg-gray-100">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
             class="size-full object-cover transition duration-500 group-hover:scale-105">
        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if ($product->isOnSale())
                <span class="badge bg-accent text-on-accent">-{{ $product->discountPercent() }}%</span>
            @endif
            @unless ($product->inStock())
                <span class="badge bg-gray-900 text-white">Esgotado</span>
            @endunless
        </div>
    </a>
    <div class="mt-3 flex flex-1 flex-col">
        @if ($product->relationLoaded('category') && $product->category)
            <p class="text-xs font-medium tracking-wide text-gray-500 uppercase">{{ $product->category->name }}</p>
        @endif
        <h3 class="mt-0.5 line-clamp-2 text-sm font-medium text-gray-800">
            <a href="{{ route('product', $product) }}" class="hover:underline">{{ $product->name }}</a>
        </h3>
        <x-price :product="$product" class="mt-2" />
        <form method="POST" action="{{ route('cart.store') }}" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="btn-outline btn-sm w-full" @disabled(! $product->inStock())>
                <x-icon name="cart" class="size-4" />
                {{ $product->inStock() ? 'Adicionar ao carrinho' : 'Indisponível' }}
            </button>
        </form>
    </div>
</article>
