<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;


class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        // Vue de la page de connexion
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // Vue de la page d'inscription
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // Vue de la demande de reinitialisation de mot de passe
        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });

        // Vue du formulaire de nouveau mot de passe
        Fortify::resetPasswordView(fn ($request) => view('auth.reset-password', [
            'token' => $request->route('token'),
            'email' => $request->email,
        ]));
        // Vue de verification d'email
        Fortify::verifyEmailView(function () {
            return view('auth.verify-email');
        });

        // Vue de confirmation du mot de passe
        Fortify::confirmPasswordView(function () {
            return view('auth.confirm-password');
        });

        // Vue de l'authentification a deux facteurs
        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-challenge');
        });



        //  Redirection après la connexion réussie
        Fortify::redirects('login', function(){
            // Auth::user() est l'utilisateur actuellement connecté
            $user = Auth::user();

            // Redirection selon le role 
            return match($user->role){
                'admin'      => route('admin.dashboard'),
                'personnel'  => route('personnels.dashboard'),
                'etudiant'   => route('etudiants.dashboard'),
                'enseignant' => route('enseignants.dashboard'),
                default       => route('acceuil'),
            };
        });



        // Redirection après inscription réussie
        Fortify::redirects('register', function () {
        // Vérifier si la vérification email est activée
            if (Features::enabled(Features::emailVerification())) {
                return route('verification.notice');
        }
            return route('acceuil');
        });

        // Redirection après confirmation du mot de passe
        Fortify::redirects('password-confirmation', '/acceuil');

        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);
        // Protege contre les attaques par bruteforce
        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
        // Limiter la 2 FA (3 tentatives / minute )
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}