<?php
namespace App\Core;

// La seule classe qui lit $_SERVER, $_GET et $_POST
class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // Chemin demandé, sans paramètres ni barre finale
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

    private function nettoyer(mixed $valeur): string
    {
        return is_string($valeur) ? trim($valeur) : '';
    }
}
