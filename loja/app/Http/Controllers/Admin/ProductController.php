<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->string('q')->trim()->value())
            ->when($request->filled('categoria'), fn ($q) => $q->where('category_id', $request->integer('categoria')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['is_active' => true]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produto criado.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return back()->with('success', 'Produto atualizado.');
    }

    public function destroy(Product $product)
    {
        $this->deleteFile($product->image);
        foreach ($product->gallery ?? [] as $path) {
            $this->deleteFile($path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produto excluído.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('products')->ignore($product?->id)],
            'sku' => ['nullable', 'string', 'max:60', Rule::unique('products')->ignore($product?->id)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'max:500', 'regex:#^(https?://|/fotos/)#i'],
            'gallery_files.*' => ['image', 'max:4096'],
            'remove_gallery' => ['array'],
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image_file')) {
            $this->deleteFile($product?->image);
            $data['image'] = $request->file('image_file')->store('products', 'public');
        } elseif (! empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        }

        $gallery = collect($product?->gallery ?? [])
            ->reject(function ($path) use ($request) {
                $remove = in_array($path, $request->input('remove_gallery', []), true);
                if ($remove) {
                    $this->deleteFile($path);
                }

                return $remove;
            });
        foreach ($request->file('gallery_files', []) as $file) {
            $gallery->push($file->store('products', 'public'));
        }
        $data['gallery'] = $gallery->values()->all();

        unset($data['image_file'], $data['image_url'], $data['gallery_files'], $data['remove_gallery']);

        return $data;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
