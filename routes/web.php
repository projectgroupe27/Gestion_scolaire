<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\EntiteController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\EnseignantDashboardController;
use App\Http\Controllers\Dashboard\EtudiantDashboardController;
use App\Http\Controllers\Dashboard\PersonnelDashboardController;

// Route publique

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : view('accueil');
});

Route::post('/report', function(\Illuminate\Http\Request $request) {
    $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email',
        'type'    => 'required|string',
        'message' => 'required|string|min:10',
    ]);

  
    return back()->with('success', 'Votre signalement a bien été envoyé. Merci !');
})->name('report.send');

// Pages statiques
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/how-it-works', fn() => view('pages.how-it-works'))->name('how-it-works');
Route::get('/privacy', fn() => view('pages.privacy'))->name('privacy');
Route::get('/terms', fn() => view('pages.terms'))->name('terms');
Route::get('/help', fn() => view('pages.help'))->name('help');
Route::get('/faq', fn() => view('pages.faq'))->name('faq');
Route::get('/report', fn() => view('pages.report'))->name('report');
// Routes authentifiées

Route::middleware(['auth'])->group(function () {

    // ── Dashboards par rôle 
    Route::get('/dashboard', function () {
        return match (Auth::user()->role) {
            'admin'      => redirect()->route('admin.dashboard'),
            'enseignant' => redirect()->route('enseignants.dashboard'),
            'etudiant'   => redirect()->route('etudiants.dashboard'),
            'personnel'  => redirect()->route('personnels.dashboard'),
            default      => abort(403),
        };
    })->name('dashboard');

    Route::get('/admin/dashboard',      [AdminDashboardController::class,      'index'])->name('admin.dashboard')->middleware('role:admin');
    Route::get('/enseignants/dashboard', [EnseignantDashboardController::class, 'index'])->name('enseignants.dashboard')->middleware('role:enseignant');
    Route::get('/etudiants/dashboard',   [EtudiantDashboardController::class,   'index'])->name('etudiants.dashboard')->middleware('role:etudiant');
    Route::get('/personnels/dashboard',  [PersonnelDashboardController::class,  'index'])->name('personnels.dashboard')->middleware('role:personnel');


    //  ROUTES CONTESTATIONS


    // ── Côté Étudiant ──
    Route::prefix('mes-notes')->name('etudiant.')->group(function () {

        // Liste des notes avec bouton contester
        Route::get('/', [App\Http\Controllers\ContestationController::class, 'mesNotes'])
            ->name('notes');

        // Soumettre une contestation
        Route::post('/contester/{note}', [App\Http\Controllers\ContestationController::class, 'contester'])
            ->name('contester');
    });

    // ── Côté Admin ──
    Route::prefix('contestations')->name('contestations.')->group(function () {

        // Tableau de bord
        Route::get('/', [App\Http\Controllers\ContestationController::class, 'index'])
            ->name('index');

        // Transmettre à l'enseignant
        Route::post('/{contestation}/transmettre', [App\Http\Controllers\ContestationController::class, 'transmettre'])
            ->name('transmettre');

        // Rejeter
        Route::post('/{contestation}/rejeter', [App\Http\Controllers\ContestationController::class, 'rejeter'])
            ->name('rejeter');

        // Accepter la révision de l'enseignant
        Route::post('/{contestation}/accepter', [App\Http\Controllers\ContestationController::class, 'accepter'])
            ->name('accepter');
    });

    // ── Côté Enseignant ──
    Route::prefix('mes-contestations')->name('enseignant.')->group(function () {

        // Liste des contestations transmises
        Route::get('/', [App\Http\Controllers\ContestationController::class, 'mesContestations'])
            ->name('contestations');

        // Soumettre une révision
        Route::post('/{contestation}/reviser', [App\Http\Controllers\ContestationController::class, 'reviser'])
            ->name('reviser');
    });


    //  ROUTES PARAMÈTRES


    // ── Profil (tous les rôles) ──
    Route::prefix('parametres')->name('parametres.')->group(function () {

        // Page profil
        Route::get('/profil', [\App\Http\Controllers\ParametreController::class, 'profil'])
            ->name('profil');

        // Mettre à jour le profil
        Route::post('/profil', [\App\Http\Controllers\ParametreController::class, 'updateProfil'])
            ->name('profil.update');

        // Mettre à jour le mot de passe
        Route::post('/mot-de-passe', [\App\Http\Controllers\ParametreController::class, 'updateMotDePasse'])
            ->name('mot-de-passe.update');

        // ── Admin uniquement ──
        Route::get('/admin', [\App\Http\Controllers\ParametreController::class, 'admin'])
            ->name('admin');

        Route::post('/admin', [\App\Http\Controllers\ParametreController::class, 'updateAdmin'])
            ->name('admin.update');
    });

    // Admin uniquement 
    Route::middleware(['role:admin'])->group(function () {


        // Personnels
        Route::resource('personnels', PersonnelController::class);


        // Utilisateurs
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/activer',   [UserController::class, 'activer'])->name('users.activer');
        Route::patch('users/{user}/suspendre', [UserController::class, 'suspendre'])->name('users.suspendre');
    });

    // Personnel & Admin 
    Route::middleware(['role:admin,personnel'])->group(function () {
        // Étudiants
        Route::resource('etudiants', EtudiantController::class);

        // Enseignants
        Route::resource('enseignants', EnseignantController::class);
    });

    // Inscriptions
    Route::resource('inscriptions', InscriptionController::class);
    Route::patch('inscriptions/{inscription}/valider', [InscriptionController::class, 'valider'])->name('inscriptions.valider');
    Route::patch('inscriptions/{inscription}/rejeter', [InscriptionController::class, 'rejeter'])->name('inscriptions.rejeter');
    Route::get('inscriptions/{inscription}/attestation', [InscriptionController::class, 'attestation'])
        ->name('inscriptions.attestation');

    Route::get('/etudiant/profil',  [EtudiantController::class, 'profil'])->name('etudiants.profil');
    Route::put('/etudiant/profil',  [EtudiantController::class, 'updateProfil'])->name('etudiant.profil.update');

    // Enseignant & Admin 
    Route::middleware(['role:admin,enseignant'])->group(function () {

        Route::get('enseignants/{enseignant}/etudiants', [EnseignantController::class, 'etudiants'])->name('enseignants.etudiants');
        Route::resource('etudiants', EtudiantController::class)->only('show');
    });
    // Notes
    Route::middleware(['role:admin,personnel,enseignant'])->group(function () {

        // Matières
        Route::resource('matieres', MatiereController::class);

        // Parcours saisie notes
        Route::get('notes/saisie/entites',                                          [NoteController::class, 'choisirEntite'])->name('notes.choisir-entite');
        Route::get('notes/saisie/entites/{entite}/filieres',                        [NoteController::class, 'choisirFiliere'])->name('notes.choisir-filiere');
        Route::get('notes/saisie/entites/{entite}/filieres/{filiere}/matieres',     [NoteController::class, 'choisirMatiere'])->name('notes.choisir-matiere');
        Route::get('notes/saisie/matieres/{matiere}',                               [NoteController::class, 'saisieParMatiere'])->name('notes.saisie');
        Route::post('notes/saisie/matieres/{matiere}',                              [NoteController::class, 'enregistrerNotes'])->name('notes.enregistrer');
        Route::post('notes/valider/matieres/{matiere}',                             [NoteController::class, 'valider'])->name('notes.valider');
        Route::get('notes/valider/matieres/{matiere}', function () {
            return redirect()->route('notes.choisir-entite')
                ->with('error', 'Action non autorisée.');
        })->middleware('auth');
        // CRUD standard
        Route::resource('notes', NoteController::class)->except(['create', 'store']);
    });
    Route::middleware(['role:admin,personnel'])->group(function () {
        Route::resource('entites',      EntiteController::class);
        Route::resource('departements', DepartementController::class);
        Route::resource('filieres',     FiliereController::class);
    });

    // Route publique pour les filières par entité (utilisée en AJAX)
    Route::get('/api/entites/{entite}/filieres', function (App\Models\Entite $entite) {
        return $entite->filieres()->orderBy('nom')->get(['id', 'nom', 'type']);
    })->middleware('auth');

    Route::get('/etudiant/cursus', [EtudiantController::class, 'cursus'])
        ->name('etudiant.cursus')
        ->middleware('role:admin,personnel,etudiant');
    Route::get('etudiants/{etudiant}/releve', [EtudiantController::class, 'releveNotes'])
        ->name('etudiants.releve')
        ->middleware('role:admin,personnel,etudiant');
    Route::get('etudiant/cursus/pdf', [EtudiantController::class, 'cursusPdf'])
    ->name('etudiants.cursus.pdf');
});
