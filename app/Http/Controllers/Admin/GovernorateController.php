<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Governorate;
use Illuminate\Http\Request;

class GovernorateController extends Controller
{
    public function index()
    {
        return view('admin.governorates.index', ['governorates' => Governorate::orderBy('name')->get()]);
    }

public function store(Request $request)
{
    Governorate::create($request->validate([
        'name' => 'required|string|unique:governorates,name',
        'shipping_fee' => 'required|numeric|min:0',
    ]));

    return back();
}

public function update(Request $request, Governorate $governorate)
{
    $data = $request->validate([
        'name' => "required|string|unique:governorates,name,{$governorate->id}",
        'shipping_fee' => 'required|numeric|min:0',
    ]);
    $governorate->update($data + ['is_active' => $request->boolean('is_active')]);

    return back();
}


}
