<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $request): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $action]) {
            if (preg_match($this->construire_motif($motif), $request->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $request->methode()) {
                continue;
            }

            // $trouve[0] est le chemin entier : on ne garde que les paramètres capturés
            array_shift($trouve);
            [$classe, $methode] = $action;
            $controleur = new $classe($request);
            $controleur->$methode(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($request);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }

    // Transforme '/equipements/{id}' en expression régulière
    private function construire_motif(string $route): string
    {
        $contraintes = ['id' => '[0-9]+'];

        $motif = preg_replace_callback(
            '#\{([a-z]+)\}#',
            fn (array $m): string => '(' . ($contraintes[$m[1]] ?? '[^/]+') . ')',
            $route
        );

        return '#^' . $motif . '$#';
    }
}
