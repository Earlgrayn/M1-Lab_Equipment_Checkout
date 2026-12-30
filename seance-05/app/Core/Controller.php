<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees, EXTR_SKIP);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean(); // for layout

        $chemin = $this->requete->chemin();
        $flash = $this->lireFlash();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    // Publique car le routeur l'appelle aussi pour les erreurs 404 et 405
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }

    protected function messageFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    private function lireFlash(): ?string
    {
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $message;
    }
}
