<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_superadmin) {
            abort(403, 'Hanya Superadmin yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
