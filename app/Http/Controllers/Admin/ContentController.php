<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function edit()
    {
        $content = SiteContent::pluck('content_value', 'content_key');

        return view('admin.content.edit', compact('content'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['contact_text' => 'required|string']);

        SiteContent::updateOrCreate(['content_key' => 'contact_text'], ['content_value' => $data['contact_text']]);

        return back()->with('success', 'اتحفظ.');
    }
}
