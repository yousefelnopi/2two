<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        return view('admin.colors.index', ['colors' => Color::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Color::create($request->validate([
            'name' => 'required|string|max:50|unique:colors,name',
            'hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]));

        return back();
    }

    public function update(Request $request, Color $color)
    {
        $color->update($request->validate([
            'name' => "required|string|max:50|unique:colors,name,{$color->id}",
            'hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]));

        return back();
    }

    public function destroy(Color $color)
    {
        if ($color->productColors()->exists()) {
            return back()->withErrors(['color' => 'اللون مستخدم في منتجات.']);
        }

        $color->delete();

        return back();
    }
}
