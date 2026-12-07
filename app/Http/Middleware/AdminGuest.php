<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Jika sudah login, halaman login diarahkan ke dashboard.
 */
class AdminGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
