<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('is_admin')) {
            return redirect('/login')->with('error', 'Akses ditolak. Hanya admin yang bisa masuk.');
        }

        return $next($request);
    }
}
