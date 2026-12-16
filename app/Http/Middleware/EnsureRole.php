<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Silakan masuk terlebih dahulu.'], 401)
                : redirect('/login');
        }

        if (!in_array($user->role, $roles, true)) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Anda tidak memiliki akses ke halaman ini.'], 403)
                : redirect($user->dashboardPath());
        }

        return $next($request);
    }
}
