<?php

namespace App\Http\Middleware;

use Closure;

class DisableSessionForApi
{
    public function handle($request, Closure $next)
    {
        // Matikan session untuk request API
        $request->setLaravelSession(null);
        return $next($request);
    }
}
