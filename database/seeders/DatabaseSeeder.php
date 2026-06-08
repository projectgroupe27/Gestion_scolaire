<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Semestre;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\EnseignantMatiere; 
use App\Models\Note;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    //  Constantes de configuration
    private const ANNEE        = '2025-2026';
    private const MDP_ADMIN    = 'Admin';
    private const MDP_ENS      = 'Enseignant';
    private const MDP_PERSO    = 'Personnel';
    private const MDP_ETU      = 'Etudiant';

    /**
     * Remplir la base de données avec des données de test réalistes.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════╗');
        $this->command->info('║     Seeding base de données...       ║');
        $this->command->info('╚══════════════════════════════════════╝');

        // Appeler les seeders spécifiques
        $this->call(UserSeeder::class);
        // Les autres seeders sont appelés depuis UserSeeder pour garantir l'ordre de création
        // --------------------------------------------------------------
        $this->command->line('  → Créations semestres...');
        $this->call(SemestreSeeder::class);
        // --------------------------------------------------------------
        $this->command->line('  → Création des etudiants...');
        $this->call(EtudiantSeeder::class);
        // --------------------------------------------------------------
        $this->command->line('  → Création des filières...');
        $this->call(FiliereSeeder::class);
        // --------------------------------------------------------------
        $this->command->line('  → Création des matières...');
        $this->call(MatiereSeeder::class);
    }
}