<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Pas connecté → login
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter.');
        }

        // Email non vérifié
        if (method_exists($user, 'hasVerifiedEmail') && !$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('warning', 'Vérifiez votre email avant de continuer.');
        }

        // Vérification rôle (sécurisée)
        $userRole = $user->role ?? null;

        if (!$userRole || !in_array($userRole, $roles)) {
            abort(403, 'Accès refusé. Vous n\'avez pas les permissions requises.');
        }

        return $next($request);
    }
}
