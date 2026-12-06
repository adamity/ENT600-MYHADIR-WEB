<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // A deactivated account loses its web session too, not just new logins.
        if ($request->user() && ! $request->user()->is_active && ! $request->is('api/*')) {
            Auth::guard('web')->logout();

            return redirect()->route('login');
        }

        abort_unless(in_array($request->user()?->role?->value, $roles, true), 403, 'Your account cannot do this.');

        return $next($request);
    }
}
