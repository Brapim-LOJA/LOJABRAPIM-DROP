<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'short_description', 'description',
        'price', 'compare_at_price', 'stock', 'image', 'gallery', 'is_active', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock' => 'integer',
            'gallery' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(fn (Builder $q) => $q
            ->where('name', 'like', "%{$term}%")
            ->orWhere('short_description', 'like', "%{$term}%")
            ->orWhere('sku', $term));
    }

    public function scopeSorted(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'menor-preco' => $query->orderBy('price'),
            'maior-preco' => $query->orderByDesc('price'),
            'nome' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->latest(),
        };
    }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image) ?? Media::placeholder();
    }

    /** @return list<string> */
    public function getImagesAttribute(): array
    {
        return collect([$this->image, ...($this->gallery ?? [])])
            ->filter()
            ->map(fn ($path) => Media::url($path))
            ->values()
            ->whenEmpty(fn ($c) => $c->push(Media::placeholder()))
            ->all();
    }

    public function isOnSale(): bool
    {
        return $this->compare_at_price && $this->compare_at_price > $this->price;
    }

    public function discountPercent(): int
    {
        return $this->isOnSale()
            ? (int) round((1 - $this->price / $this->compare_at_price) * 100)
            : 0;
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    /** Valor de cada parcela sem juros (até 12x, parcela mínima R$ 10). */
    public function installments(): array
    {
        $times = max(1, min(12, (int) floor($this->price / 10)));

        return [$times, round($this->price / $times, 2)];
    }
}
