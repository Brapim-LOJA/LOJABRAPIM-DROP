<div class="pointer-events-none fixed inset-x-0 top-4 z-50 flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6">
    @foreach (['success' => 'bg-gray-900 text-white', 'error' => 'bg-red-600 text-white'] as $type => $classes)
        @if (session($type))
            <div data-flash role="status" class="pointer-events-auto flex max-w-sm items-start gap-3 rounded-xl px-4 py-3 text-sm shadow-lg transition duration-500 shadow-black/10 {{ $classes }}">
                <x-icon :name="$type === 'success' ? 'check' : 'x'" class="mt-0.5 size-4 shrink-0" />
                <p class="flex-1">{{ session($type) }}</p>
                @if ($type === 'success' && session('cart_added'))
                    <a href="{{ route('cart.index') }}" class="font-semibold underline">Ver carrinho</a>
                @endif
                <button type="button" data-flash-close class="opacity-70 hover:opacity-100" aria-label="Fechar"><x-icon name="x" class="size-4" /></button>
            </div>
        @endif
    @endforeach
</div>
