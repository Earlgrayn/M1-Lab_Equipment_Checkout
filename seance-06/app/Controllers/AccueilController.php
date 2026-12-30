<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $counts = [];
        foreach (array_keys(ETATS) as $etat) {
            $counts[$etat] = 0;
        }

        foreach (Equipement::decompte() as $etat => $total) {
            $counts[$etat] = $total;
        }

        afficher('accueil', ['counts' => $counts], 'Accueil');
    }
}
