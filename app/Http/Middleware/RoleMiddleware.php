<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles  ('admin', 'user', dsb)
     * @return mixed
     */
    // public function handle(Request $request, Closure $next, ...$roles)
    // {
    //     // Pastikan user login
    //     if (!auth()->check()) {
    //         return response()->json(['message' => 'Unauthorized'], 401);
    //     }

    //     // Kalau role user ada di daftar role yang diizinkan
    //     if (!in_array(auth()->user()->role, $roles)) {
    //         return response()->json(['message' => 'Forbidden, role not allowed'], 403);
    //     }

    //     return $next($request);
    // }
}
