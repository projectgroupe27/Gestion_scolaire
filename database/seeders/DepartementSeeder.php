<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;
use App\Models\Personnel;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement ('SET FOREIGN_KEY_CHECKS=0') ; // Desactiver les FK
        Departement::truncate (); // Vider la table
        DB::statement('SET FOREIGN_KEY_CHECKS=1') ; // Reactiver les FK

        $personnels = Personnel::pluck('id')->toArray();
        $ids = array_values($personnels);
        $departements = [
        [
        'nom' => 'Informatique',
        'personnel_id' => $ids[0], 
        ], 
        [
        'nom' => 'Biologie',
        'personnel_id' => $ids[1], 
        ], 
        [
        'nom' => 'Mathématique',
        'personnel_id' => $ids[2], 
        ], 
        [
        'nom' => 'Physique Chimie',
        'personnel_id' => $ids[0], 
        ], 
    ];
    
    Departement::insert($departements);
    }
    
    
}