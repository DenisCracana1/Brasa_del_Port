<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Deixa passar només els usuaris amb rol "admin".
     * (El middleware "auth" ja s'executa abans i envia els visitants al login.)
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Només els administradors poden accedir a aquesta zona.');
        }

        return $next($request);
    }
}
