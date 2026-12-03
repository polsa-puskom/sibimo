<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;

class RedirectIfAuthenticated extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response | JsonResponse
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            // Cek role yang langsung dari auth (admin, mahasiswa, akademik, perpustakaan)
            return match ($role) {
                'admin' => redirect()->route('admin.dashboard.index'),
                'mahasiswa' => redirect()->route('mahasiswa.dashboard.index'),
                'akademik' => redirect()->route('akademik.dashboard.index'),
                'perpustakaan' => redirect()->route('perpustakaan.dashboard.index'),

                // Untuk dosen: cek role dari session
                default => match (session('active_role')) {
                    'kaprodi' => redirect()->route('kaprodi.dashboard.index'),
                    'dospem' => redirect()->route('dospem.dashboard.index'),
                    'direktur' => redirect()->route('direktur.dashboard.index'),
                    default => redirect('/'),
                }
            };
        }

        return $next($request);
    }
}
