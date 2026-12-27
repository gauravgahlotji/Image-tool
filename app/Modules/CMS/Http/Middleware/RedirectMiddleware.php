<?php

namespace App\Modules\CMS\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && Schema::hasTable('redirects')) {
            $path = '/' . ltrim($request->path(), '/');
            $redirect = Redirect::where('source_path', $path)->where('is_active', true)->first();

            if ($redirect) {
                $redirect->increment('hit_count');
                return redirect()->to($redirect->target_url, $redirect->status_code ?: 301);
            }
        }

        return $next($request);
    }
}
