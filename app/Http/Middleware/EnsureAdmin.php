<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Allow first admin creation when no admin exists
        if (User::where('role', 'admin')->count() === 0) {
            return $next($request);
        }

        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
