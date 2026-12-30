<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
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

        $this->vue('accueil', ['counts' => $counts], 'Accueil');
    }
}
