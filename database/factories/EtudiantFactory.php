<?php

namespace Database\Factories;
use Illuminate\Support\Facades\Hash;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Validation\Rules\Unique;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    private const MDP_ETU = 'Etudiant';

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sexe = fake()-> randomElement(['M', 'F']);

        $prenom = $sexe === 'M'
            ? fake()->randomElement([
                'Frédéric', 'Pierre', 'Jean', 'Prudence' , 'Kofi','Landry','Nicola', 'Ramdane',
                'Fréjus', 'Amos', 'Emmanuel', 'Samuel' , 'David' ,'Nathan', 'Arnaud','Euloge', 'Chédracques',
                'Cédric', 'Rodrigue', 'Wilfried', 'Ulrich', 'Lionel', 'Hervé', 'Ghislain','Yve','César', 'Jacques',
                'Blaise', 'Serge', 'Dominique', 'Georges', 'Ernest', 'Auguste', 'Fidèle', 'Romain', 'Jean-Baptiste',

            ])
            : fake () -> randomElement([
                'Marie','Sophie' , 'Aline' , 'Fatima ' , 'Grace' ,'Esther','Merveille', 'Yemima', 'Réthis',
                'Albertine', 'Rose' , 'Priscille', 'Marina', 'Comforte' ,'Patience','Leatitia','Bernice','Félicité',
                'Mireille', 'Clarisse', 'Solange', 'Bernadette', 'Chantal', 'Victoire', 'Christelle', 'Gloria', 'Génévieve',
                'Noëlla', 'Carine', 'Daniella', 'Josiane', 'Marina', 'Immacullée','Aspasie', 'Célestine', 'Aïssatou', 'Daphné',
                 'Sonia', 'Mélanie', 'Nathalie', 'Adélaïde', 'Fleur', 'Claudine',
            ]);

        $nom = fake () -> randomElement([
            'KOUASSI', 'AGOSSA', ' DOSSOU','HOUNSOU', 'AMOUSSOU','OFIE','AYAKA','KANVI','AGOSSADOU',
            'DJOSSOU', 'GNANSOUNOU','AZONDEKON','SOGLO', 'KPODE', 'TOSSA','KEKE', 'GNIMASSOU', 'ETEKA',
            'TOSSOU', 'BEHANZIN', 'ZINSOU' , 'ADJOVI' , 'AKPO', 'OGOU', 'BADA', 'TANGNI', 'AYELODJOU', 'TOFFA',
            'KOFFI','TOHA', 'KOUROUMA', 'HOUNSOU', 'AMOUSSOU', 'MAFFON', 'SODJINOU', 'IKO', 'GBAGIDI'
            ]);

            $email = strtolower(
                Str::ascii($prenom).$nom.fake()->numberBetween(100,9999).'@etu.uac.bj'
            );

            $villesBenin = [
                'Cotonou', 'Porto-Novo', 'Parakou', 'Abomey' , 'Bohicon','Djougou','Tanguieta','Savé',
                'Kandi', 'Natitingou',  'Ouidah', 'Lokossa', 'Calavi','Dassa-Zoumé', 'Glazoué', 'Bembèrèkè',
                'Savalou', 'Banikoara', 'Kérou', 'Pobè', 'Djougou', 'Nikki', 'Sakété', 'Kétou', 'Bantè', 'Adjarra',
                'Zogbodomey',
            ];
            $quartiersBenin = [
                'Akpakpa', 'Agla', 
                'Vèdoko', 'Cadjèhoun', 
                'Fidjrossè', 'Gbéto', 
                'Hêvié', 'Kpota',   
                'Kpanroun', 'Mènontin', 
                'Missérété', 'Ouidah', 
                'Sèmè-Podji', 'Zè', 
                'Abomey-Calavi', 'Allada', 
                'Akassato', 'Aitchédji',
                'Agassa-godomey', 'Godomey',
                'Sô-Ava', 'Akonville',
            ];
            $telephone = '+229 01' . fake()->numerify('########');
            $annee = date('y');
            $numero = fake()->unique()->numberBetween(100,9999);
            $matricule = 'ETU'.$numero.$annee;

            $users = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'name' => strtolower($prenom).fake()->numberBetween(100,9999),
                'email' => $email,
                'role' => 'etudiant',
                'email_verified_at' => now(),
                'password' => Hash::make(self::MDP_ETU),
            ]);
        return [

            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'matricule' => $matricule,
            'telephone' => $telephone,
            'sexe' => $sexe,
            'date_naissance' => fake()->dateTimeBetween('-30 years','-18 years'),
            'lieu_naissance' => fake()->randomElement($villesBenin),
            'residence_actuelle' => fake()->randomElement($quartiersBenin),
            'user_id' => $users->id,
            'photo' => null,
            'nationalite' => 'Beninoise',
        ];
    }
}