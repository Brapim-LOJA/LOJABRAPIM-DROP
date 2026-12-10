<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('account.wishlist', [
            'products' => $request->user()->wishlist()->active()->latest('wishlist_items.created_at')->get(),
        ]);
    }

    public function toggle(Request $request, Product $product)
    {
        $result = $request->user()->wishlist()->toggle($product->id);
        $added = ! empty($result['attached']);

        return back()->with('success', $added ? 'Adicionado à sua lista de desejos.' : 'Removido da sua lista de desejos.');
    }
}
