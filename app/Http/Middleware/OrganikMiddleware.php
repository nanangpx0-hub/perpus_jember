<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OrganikMiddleware
{
    /**
     * Handle an incoming request for Organik routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')
                ->with('warning', 'Silakan masuk terlebih dahulu untuk mengakses dashboard Organik.');
        }

        if (Auth::user()->status !== 'active') {
            Auth::logout();

            return redirect()->route('admin.login')
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi pengelola sistem.');
        }

        if (Auth::user()->role !== User::ROLE_ORGANIK) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh pengguna dengan role Organik.');
        }

        return $next($request);
    }
}
