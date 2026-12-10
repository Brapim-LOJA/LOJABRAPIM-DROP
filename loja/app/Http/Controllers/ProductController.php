<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::active()
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('store.product', [
            'product' => $product->load('category'),
            'related' => $related,
            'inWishlist' => auth()->user()?->hasInWishlist($product) ?? false,
        ]);
    }
}
