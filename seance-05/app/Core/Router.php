<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $chemin = $requete->chemin();
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, [$classe, $methode]]) { // is this a freaking destructuration...well, similar enough
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($requete);
            $controleur->$methode(...array_map('intval', $trouve));
            return;
        }

        $erreurs = new Controller($requete);
        if ($chemin_connu) {
            $erreurs->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $erreurs->erreur(404, 'Page introuvable.');
    }
}
