<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // افترض إن عندك عمود is_admin في جدول users (1 = admin)
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized'); // منع الوصول لو مش admin
        }

        return $next($request);
    }
}
