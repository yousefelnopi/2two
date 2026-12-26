<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $products = Product::active()
            ->whereHas('category', fn ($q) => $q->active())
            ->latest()
            ->paginate(12);

        return view('shop', compact('products'));
    }

    public function show(Category $category)
    {
        abort_unless($category->is_active, 404);

        $products = $category->products()->active()->latest()->paginate(12);

        return view('category', compact('category', 'products'));
    }
}
