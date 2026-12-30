<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // path no param or final slash previously chemin_courant()
    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return $this->nettoyer($_GET[$cle] ?? '');
    }

    public function post(string $cle): string
    {
        return $this->nettoyer($_POST[$cle] ?? '');
    }

    // Ignore les valeurs qui ne sont pas du texte
    private function nettoyer(mixed $valeur): string
    {
        return is_string($valeur) ? trim($valeur) : '';
    }
}
