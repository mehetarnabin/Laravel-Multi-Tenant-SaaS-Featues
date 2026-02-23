<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    public function __construct(protected TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $this->tenantContext->setTenantId(Auth::user()->company_id);
        }

        return $next($request);
    }
}
