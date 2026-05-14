<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureUserHasRole
{
    /**
     * @param  string  $roles  Liste séparée par « | » (ex. sage_femme|admin).
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();
        if ($user === null) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        $allowed = array_filter(array_map('trim', explode('|', $roles)));
        foreach ($allowed as $slug) {
            if ($user->hasRole($slug)) {
                return $next($request);
            }
        }

        return response()->json(['message' => 'Non autorisé.'], 403);
    }
}
