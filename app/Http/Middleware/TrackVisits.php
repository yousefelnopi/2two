<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrackVisits
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->cookie('visitor_key');

        if (! $key || ! Str::isUuid($key)) {
            $key = (string) Str::uuid();
            cookie()->queue('visitor_key', $key, 60 * 24 * 365);
        }

        // مرة واحدة في اليوم لكل زائر
        Visit::insertOrIgnore([
            'visitor_key' => $key,
            'visit_date' => today()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        view()->share('visitsCount', Visit::count());

        return $next($request);
    }
}
