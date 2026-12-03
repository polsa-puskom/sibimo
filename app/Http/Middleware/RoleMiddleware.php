<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\DosenRole; 

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            abort(403, 'Unauthenticated');
        }

        $user = Auth::user();
        $dosenRoles = ['kaprodi', 'dospem', 'direktur'];

        if (in_array($role, $dosenRoles, true)) {
            $hasRole = DosenRole::where('id_dosen', $user->id_dosen)
                ->where('role', $role)
                ->exists();

            if (!$hasRole) {
                abort(403, 'Unauthorized role');
            }

            session(['active_role' => $role]);

            return $next($request);
        }

        if ($user->role !== $role) {
            abort(403, 'Unauthorized role');
        }

        session(['active_role' => $role]);

        return $next($request);
    }
}
