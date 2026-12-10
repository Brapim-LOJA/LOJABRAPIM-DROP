<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('store.home', [
            'featured' => Product::active()->where('is_featured', true)->latest()->take(8)->get(),
            'latest' => Product::active()->latest()->take(8)->get(),
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->active()])->take(6)->get(),
            'testimonials' => Testimonial::active()->take(9)->get(),
        ]);
    }
}
