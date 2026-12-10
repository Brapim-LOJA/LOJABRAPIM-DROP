<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Carrinho guardado na sessão: [product_id => quantidade].
 * Preços sempre vêm do banco, nunca da sessão.
 */
class Cart
{
    private const KEY = 'cart';

    private ?Collection $cache = null;

    public function __construct(private Session $session) {}

    public function add(Product $product, int $quantity = 1): void
    {
        $lines = $this->raw();
        $lines[$product->id] = ($lines[$product->id] ?? 0) + $quantity;
        $this->save($lines);
    }

    public function update(int $productId, int $quantity): void
    {
        $lines = $this->raw();

        if ($quantity <= 0) {
            unset($lines[$productId]);
        } else {
            $lines[$productId] = $quantity;
        }

        $this->save($lines);
    }

    public function remove(int $productId): void
    {
        $this->update($productId, 0);
    }

    public function clear(): void
    {
        $this->save([]);
    }

    /** @return Collection<int, object{product: Product, quantity: int, total: float}> */
    public function items(): Collection
    {
        if ($this->cache) {
            return $this->cache;
        }

        $lines = $this->raw();
        if (! $lines) {
            return $this->cache = collect();
        }

        $products = Product::active()->whereIn('id', array_keys($lines))->get()->keyBy('id');

        // Remove itens que deixaram de existir e limita ao estoque
        $clean = [];
        $items = collect();
        foreach ($lines as $id => $qty) {
            $product = $products->get($id);
            if (! $product || ! $product->inStock()) {
                continue;
            }
            $qty = min($qty, $product->stock);
            $clean[$id] = $qty;
            $items->push((object) [
                'product' => $product,
                'quantity' => $qty,
                'total' => round($product->price * $qty, 2),
            ]);
        }

        if ($clean !== $lines) {
            $this->session->put(self::KEY, $clean);
        }

        return $this->cache = $items;
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }

    public function subtotal(): float
    {
        return round($this->items()->sum('total'), 2);
    }

    public function shipping(): float
    {
        if ($this->isEmpty()) {
            return 0;
        }

        return $this->subtotal() >= (float) setting('free_shipping_min')
            ? 0
            : (float) setting('shipping_flat');
    }

    public function missingForFreeShipping(): float
    {
        return max(0, (float) setting('free_shipping_min') - $this->subtotal());
    }

    public function discount(?PaymentMethod $method): float
    {
        return $method === PaymentMethod::Pix
            ? round($this->subtotal() * (float) setting('pix_discount') / 100, 2)
            : 0;
    }

    public function total(?PaymentMethod $method = null): float
    {
        return round($this->subtotal() - $this->discount($method) + $this->shipping(), 2);
    }

    private function raw(): array
    {
        return $this->session->get(self::KEY, []);
    }

    private function save(array $lines): void
    {
        $this->cache = null;
        $this->session->put(self::KEY, $lines);
    }
}
