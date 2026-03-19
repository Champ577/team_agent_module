<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Check login
        if (!auth()->check()) {
         return redirect()->route('login')->with('error', 'Please login first');
        }

        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Access denied');
        }

        return $next($request);
    }
}