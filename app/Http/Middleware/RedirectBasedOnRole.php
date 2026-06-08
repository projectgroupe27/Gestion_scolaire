<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Redirige l'utilisateur vers son tableau de bord
     * selon son rôle dès qu'il est connecté.
     *
     * Utilisé sur les pages guest (login, register)
     * pour éviter qu'un utilisateur déjà connecté y accède.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                // Rediriger selon le rôle
                $destination = match($user->role) {
                    'admin'      => route('dashboard'),
                    'personnel'  => route('personnel.show', $user->personnel),
                    'enseignant' => route('enseignants.show', $user->enseignant),
                    'etudiant'   => route('etudiant.show', $user->etudiant),
                    default      => route('dashboard'),
                };

                return redirect($destination);
            }
        }

        return $next($request);
    }
}