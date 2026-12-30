<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $valeurs = Pret::valeursVides();

        $presel = (int) $this->requete->get('equipement');
        foreach ($equipements as $eq) {
            if ((int) $eq['id'] === $presel) {
                $valeurs['equipement'] = $eq['reference'];
            }
        }

        $this->vue('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = Pret::valeursVides();
        foreach (array_keys($valeurs) as $champ) {
            $valeurs[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($valeurs);

        if (!$erreurs) {
            $equipementId = Pret::enregistrer($valeurs);

            if ($equipementId !== null) {
                $this->messageFlash('Prêt enregistré.');
                $this->rediriger('/equipements/' . $equipementId);
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        if (!Pret::rendre($id)) {
            $this->erreur(500, "Erreur lors de l'enregistrement du retour.");
        }

        $this->messageFlash('Retour enregistré.');
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }
}
