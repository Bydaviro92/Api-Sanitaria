<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::error('No autenticado.', 401);
        }

        if (! in_array($user->role, $roles, true)) {
            return ApiResponse::error('No tienes permisos para realizar esta acción.', 403);
        }

        return $next($request);
    }
}
