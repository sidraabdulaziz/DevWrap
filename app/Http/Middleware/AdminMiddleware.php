<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!(auth()->user()->is_admin ?? false)) {
            abort(403, 'Access denied. Admins only.');
        }

        if (auth()->user()->is_blocked ?? false) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account is blocked.']);
        }

        return $next($request);
    }
}
