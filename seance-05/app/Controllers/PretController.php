<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $valeurs = Pret::valeursVides();

        $presel = (int) (Flight::request()->query->equipement ?? 0);
        foreach ($equipements as $eq) {
            if ((int) $eq['id'] === $presel) {
                $valeurs['equipement'] = $eq['reference'];
            }
        }

        afficher('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = Pret::valeursVides();
        foreach (array_keys($valeurs) as $champ) {
            $valeurs[$champ] = trim((string) (Flight::request()->data->$champ ?? ''));
        }

        $erreurs = Pret::valider($valeurs);

        if (!$erreurs) {
            $equipementId = Pret::enregistrer($valeurs);

            if ($equipementId !== null) {
                message_flash('Prêt enregistré.');
                Flight::redirect('/equipements/' . $equipementId);
                return;
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }

        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(string $id): void
    {
        $id = (int) $id;

        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        if (!Pret::rendre($id)) {
            erreur(500, "Erreur lors de l'enregistrement du retour.");
        }

        message_flash('Retour enregistré.');
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }
}
