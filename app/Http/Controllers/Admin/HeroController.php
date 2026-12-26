<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HeroController extends Controller
{
    public function index()
    {
        return view('admin.hero.index', ['videos' => HeroMedia::latest()->get()]);
    }

    public function store(Request $request)
    {
        $request->validate(['video' => 'required|file|mimetypes:video/mp4,video/webm|max:20480']);
        $path = $request->file('video')->store('hero', 'public');

        DB::transaction(function () use ($path) {
            HeroMedia::query()->update(['is_active' => false]);
            HeroMedia::create(['video_path' => $path, 'is_active' => true]);
        });

        return back();
    }
}
