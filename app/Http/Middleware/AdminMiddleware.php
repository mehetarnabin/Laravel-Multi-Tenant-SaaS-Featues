<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * We use auth()->id() (session-only, no DB query) then do our own
     * withoutGlobalScopes() lookup so that TenantScope does not filter
     * the user out before the TenantMiddleware has set the tenant context.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = auth()->id();   // reads session — no DB hit, no TenantScope

        if (!$userId) {
            abort(403, 'Unauthorized action.');
        }

        $isAdmin = User::withoutGlobalScopes()
            ->where('id', $userId)
            ->value('is_admin');

        if (!$isAdmin) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
