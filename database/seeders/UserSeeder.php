<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Personnel;
use App\Models\Enseignant;
use App\Models\Departement;
use App\Models\Entite;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    private const MDP_ADMIN = 'Admin';
    private const MDP_PERSO = 'Personnel';
    private const MDP_ENS = 'Enseignant';
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::statement('SET FOREIGN_KEY_CHECKS=0'); // Désactiver les contraintes FK
    Enseignant::truncate();
    Personnel::truncate();
    User::truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1'); // Réactiver les contraintes FK

    /* Admins 
    $this->command->line('  → Création des admins...');
    $admins = [
        ['Frédéric', 'OFIE', 'fredericofie@gmail.com'],
        ['Prudence', 'KANVI', 'prudencekanvi@gmail.com'],
        ['Landry', 'AZOGAN', 'landryazogan@gmail.com'],
        ['AGBOGBO', 'Fréjus', 'frejusagbogbo@gmail.com']
    ];

    foreach ($admins as $a) {
        User::create([
            'name'               => strtolower($a[0]).fake()->numberBetween(100,9999),
            'nom'                => $a[1],
            'prenom'             => $a[0],
            'email'              => $a[2],
            'password'           => Hash::make(self::MDP_ADMIN),
            'role'               => 'admin',
            'email_verified_at'  => now(),
        ]);
    }
    $this->command->info('Admins insérés avec succès.');
    */
    // 1. Administrateur
        $this->command->line('  → Création de l\'administrateur...');
        $admin = User::create([
            'nom'               => 'admin',
            'prenom'            => 'admin',
            'name'              => 'admin',
            'email'             => 'admin@groupe27.bj',
            'password'          => Hash::make(self::MDP_ADMIN),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);
    //  Personnels 
    $this->command->line('  → Création des personnels...');
    $personnels = [
        ['AKPO',   'Claire',   '0196025300', 'Scolarite', 'Secretaire',                    'claire.akpo@example.com','F'],
        ['KOSSOUHO',  'Primus', '0193456784', 'Scolarite', 'Chargé des inscriptions',       'primus.kossouho@example.com','M'],
        ['ARISSI', 'Marie',    '0194645678', 'Scolarite', 'Chargé de la saisie des notes', 'marie.arissi@example.com','F'],
    ];

    foreach ($personnels as $p) {
        $userP = User::create([
            'name'               => strtolower($p[1]).fake()->numberBetween(100,9999),
            'nom'                => $p[0],
            'prenom'             => $p[1],
            'email'              => $p[5],
            'password'           => Hash::make(self::MDP_PERSO),
            'role'               => 'personnel',
            'email_verified_at'  => now(),
        ]);

        Personnel::create([
            'nom'       => $p[0],
            'prenom'    => $p[1],
            'telephone' => $p[2],
            'service'   => $p[3],
            'sexe'      => $p[6],
            'poste'     => $p[4],
            'email'     => $p[5],
            'user_id'   => $userP->id,
        ]);
    }
    $this->command->info('Personnels insérés : ' . count($personnels));
    // Entité
    $this->command->line('  → Création des entités...');
    $this->call(EntiteSeeder::class);
    // Départements 
    $this->command->line('  → Créations départements...');
    $this->call(DepartementSeeder::class);

    // Enseignants 
    $this->command->line('  → Création des enseignants...');
    $departements = Departement::pluck('id', 'nom');

    $donneesEnseignants = [
        ['Jean-Pierre', 'KOFFI',     'jean.koffi@esg.com',         '0196025300', 'Professeur', 'M',  $departements['Mathématique']],
        ['Marie',       'DOSSOU',    'marie.dossou@esg.com',      '0193456784', 'Docteur',    'F', $departements['Physique Chimie']],
        ['Paul',        'AHOUANSOU', 'paul.ahouansou@esg.com',    '0194645678', 'Docteur',    'M', $departements['Biologie']],
        ['Clarisse',    'AGBANLIN',  'clarisse.agbanlin@esg.com',  '0195756789', 'Professeur', 'F', $departements['Biologie']],
        ['Didier',      'VIGAN',     'didier.vigan@esg.com',        '0196865678', 'Docteur',    'M', $departements['Biologie']], 
        ['Sophie',     'HOUNSOU',    'sophie.hounsou@esg.com',      '0168475259', 'Docteur',    'F', $departements['Mathématique']],
        ['Fernand',    'GBETO',      'fernand.gbeto@esg.com',        '0158238696', 'Docteur', 'M', $departements['Physique Chimie']],
        ['Agathe',    'LOKOSSOU',     'agathe.lokossou@esg.com',      '0158758496', 'Professeur', 'F', $departements['Informatique']],
        ['Romuald',     'DASSI',      'romual.dassi@esg.com',          '0168958456', 'Docteur', 'M', $departements['Informatique']],
        ['Béatrice',   'AZONSI',      'beatrice.azonsi@esg.com',          '0189451253', 'Docteur', 'F', $departements['Mathématique']],

        ];

    foreach ($donneesEnseignants as $e) {
        $userE = User::create([
            'name'               => strtolower($e[0]).fake()->numberBetween(100,9999),
            'email'              => $e[2],
            'nom'                => $e[1],
            'prenom'             => $e[0],
            'password'           => Hash::make(self::MDP_ENS),
            'role'               => 'enseignant',
            'email_verified_at'  => now(),
        ]);

        Enseignant::create([
            'nom'              => $e[1],
            'prenom'           => $e[0],
            'email'            => $e[2],
            'telephone'        => $e[3],
            'grade_enseignant' => $e[4],
            'sexe'             => $e[5],
            'photo'            => null,
            'user_id'          => $userE->id,
            'departement_id'   => $e[6],
        ]);
    }
    $this->command->info('Enseignants insérés : ' . count($donneesEnseignants));
    }
}