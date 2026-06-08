<?php
namespace App\Traits;

trait CalculAnneeAcademique
{
    private function anneeEnCours(): string
    {
        $annee = (int) now()->format('Y');
        $mois  = (int) now()->format('m');
        return $mois < 9 ? ($annee - 1).'-'.$annee : $annee.'-'.($annee + 1);
    }
}