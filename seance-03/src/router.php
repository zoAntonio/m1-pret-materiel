<?php
function construire_motif(string $route): string
{
    $contraintes = ['id' => '[0-9]+'];

    $motif = preg_replace_callback(
        '#\{([a-z]+)\}#',
        fn (array $m): string => '(' . ($contraintes[$m[1]] ?? '[^/]+') . ')',
        $route
    );

    return '#^' . $motif . '$#';
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match(construire_motif($motif), $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
