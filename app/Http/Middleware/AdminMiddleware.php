<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'Please sign in to access the Admin Panel.');
        }

        if (!auth()->user()->isAdmin()) {
            return redirect()->route('customer.dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }

        return $next($request);
    }
}
