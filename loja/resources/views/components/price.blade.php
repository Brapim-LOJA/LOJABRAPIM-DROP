@props(['product', 'size' => 'base'])
<div {{ $attributes }}>
    @if ($product->isOnSale())
        <p class="text-xs text-gray-400 line-through">{{ brl($product->compare_at_price) }}</p>
    @endif
    <p class="{{ $size === 'lg' ? 'text-3xl' : 'text-lg' }} font-bold tracking-tight text-gray-900">{{ brl($product->price) }}</p>
    @php([$times, $value] = $product->installments())
    @if ($times > 1)
        <p class="text-xs text-gray-500">ou {{ $times }}x de {{ brl($value) }} sem juros</p>
    @endif
</div>
