<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi halaman admin. Login dicek dari Session Laravel (manual, tanpa package auth).
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        if (!$adminId || !User::whereKey($adminId)->exists()) {
            $request->session()->forget(['admin_id', 'admin_name']);

            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $response = $next($request);

        // Cegah halaman admin muncul lagi lewat tombol Back setelah logout
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
