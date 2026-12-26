<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    public function index()
    {
        return view('admin.logo.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo_black' => 'nullable|image|mimes:png,webp|max:2048',
            'logo_white' => 'nullable|image|mimes:png,webp|max:2048',
        ]);

        foreach (['logo_black', 'logo_white'] as $key) {
            if (! $request->hasFile($key)) {
                continue;
            }

            $old = SiteContent::where('content_key', $key)->value('content_value');
            SiteContent::updateOrCreate(
                ['content_key' => $key],
                ['content_value' => $request->file($key)->store('logos', 'public')]
            );

            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }

        return back()->with('success', 'اللوجو اتحفظ.');
    }
}
