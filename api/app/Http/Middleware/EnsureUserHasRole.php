<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $allowed = array_map(fn (string $role) => Role::from($role), $roles);

        $user = $request->user();

        if (! $user || ! $user->hasRole(...$allowed)) {
            abort(403, 'Accès refusé.');
        }

        return $next($request);
    }
}
