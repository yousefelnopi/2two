<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, 'required');
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['image'] = $request->file('image')->store('categories', 'public');
        Category::create($data);

        return redirect()->route('admin.categories.index');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, 'nullable');

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index');
    }

    private function validated(Request $request, string $imageRule): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'image' => "$imageRule|image|max:2048",
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
