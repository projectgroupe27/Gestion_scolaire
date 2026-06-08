<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\UserPolicy;
use App\Models\Etudiant;
use App\Policies\EtudiantPolicy;
use App\Models\Enseignant;
use App\Policies\EnseignantPolicy;
use App\Models\Personnel;
use App\Policies\PersonnelPolicy;
use App\Models\Matiere;
use App\Policies\MatierePolicy;
use App\Models\Note;
use App\Policies\NotePolicy;
use App\Models\Inscription;
use App\Policies\InscriptionPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {   
        Carbon::setLocale('fr');
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Inscription::class, InscriptionPolicy::class);
        Gate::policy(Note::class, NotePolicy::class);
        Gate::policy(Etudiant::class, EtudiantPolicy::class);
        Gate::policy(Enseignant::class, EnseignantPolicy::class);
        Gate::policy(Personnel::class, PersonnelPolicy::class);
        Gate::policy(Matiere::class, MatierePolicy::class);
    }
}