<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        return $this->render($request);
    }

    public function category(Request $request, Category $category)
    {
        abort_unless($category->is_active, 404);

        return $this->render($request, $category);
    }

    private function render(Request $request, ?Category $category = null)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ordem' => ['nullable', 'in:relevancia,menor-preco,maior-preco,nome'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
        ]);

        $products = Product::active()
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->search($request->string('q')->trim()->value())
            ->when($request->filled('min'), fn ($q) => $q->where('price', '>=', $request->float('min')))
            ->when($request->filled('max'), fn ($q) => $q->where('price', '<=', $request->float('max')))
            ->sorted($request->input('ordem'))
            ->paginate(12)
            ->withQueryString();

        return view('store.catalog', compact('products', 'category'));
    }
}
