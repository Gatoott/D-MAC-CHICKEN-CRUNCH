<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectFilamentLogout
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($response->isRedirect() && str_contains($response->getTargetUrl(), '/admin/login')) {
            return redirect('/');
        }

        return $response;
    }
}