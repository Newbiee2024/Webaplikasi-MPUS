<?php
// app/Http/Middleware/LogUserActivity.php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogUserActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            User::where('id', $user->id)->update(['last_active_at' => now()]);
        }

        return $next($request);
    }
}