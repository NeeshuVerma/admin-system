<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProductPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        // Admin
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Product permissions
        if (in_array($user->permission, ['product_all', 'product_view'])) {
            return $next($request);
        }

        abort(403);
    }
}
