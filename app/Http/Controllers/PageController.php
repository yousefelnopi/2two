<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;

class PageController extends Controller
{
    public function about()
    {
        $about = SiteContent::where('content_key', 'about_text')->value('content_value');

        return view('about', compact('about'));
    }
}
