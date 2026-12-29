<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * role:creator        -> hanya creator
     * role:creator,user   -> salah satu dari keduanya
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        // Seharusnya tidak terjadi kalau auth:api dipasang lebih dulu
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Role dibaca dari database (bukan dari token), jadi selalu terbaru
        if (! in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'Forbidden: role Anda tidak berhak mengakses endpoint ini',
            ], 403);
        }

        return $next($request);
    }
}