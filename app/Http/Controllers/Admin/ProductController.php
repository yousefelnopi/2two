<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', ['categories' => Category::all()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, 'required');
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['main_image'] = $request->file('main_image')->store('products', 'public');
        $product = Product::create($data);

        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product->load('colors.color', 'colors.variants'),
            'categories' => Category::all(),
            'colors' => Color::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, 'nullable');

        if ($request->hasFile('main_image')) {
            Storage::disk('public')->delete($product->main_image);
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        $product->update($data);

        return back()->with('success', 'اتحفظ.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete

        return redirect()->route('admin.products.index');
    }

    // إضافة لون للمنتج بصورته ومقاساته: sizes[S]=5 و sizes[M]=3
    public function storeColor(Request $request, Product $product)
    {
        $data = $request->validate([
            'color_id' => "required|exists:colors,id|unique:product_colors,color_id,NULL,id,product_id,{$product->id}",
            'image' => 'required|image|max:2048',
            'sizes' => 'required|array',
            'sizes.*' => 'required|integer|min:0',
        ]);

        $path = $request->file('image')->store('products', 'public');

        DB::transaction(function () use ($product, $data, $path) {
            $color = $product->colors()->create(['color_id' => $data['color_id'], 'image' => $path]);

            foreach ($data['sizes'] as $size => $stock) {
                $color->variants()->create(['size' => $size, 'stock_qty' => $stock]);
            }
        });

        return back();
    }

    public function updateStock(Request $request, ProductColor $productColor)
    {
        $data = $request->validate([
            'sizes' => 'required|array',
            'sizes.*' => 'required|integer|min:0',
        ]);

        foreach ($data['sizes'] as $size => $stock) {
            $productColor->variants()->updateOrCreate(['size' => $size], ['stock_qty' => $stock]);
        }

        return back();
    }

    public function destroyColor(ProductColor $productColor)
    {
        Storage::disk('public')->delete($productColor->image);
        $productColor->delete();

        return back();
    }

    private function validated(Request $request, string $imageRule): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_percent' => 'required|integer|between:0,100',
            'main_image' => "$imageRule|image|max:2048",
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
