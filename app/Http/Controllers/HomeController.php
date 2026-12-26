<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroMedia;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'video' => HeroMedia::where('is_active', true)->first(),
            'categories' => Category::active()->get(),
            'featured' => Product::active()->where('is_featured', true)->latest()->take(8)->get(),
        ]);
    }
}
