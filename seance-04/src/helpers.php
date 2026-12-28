<?php

// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Affichage du nom de l'emprunteur: sans échappement si les failles sont actives (expérience B)
function afficher_emprunteur(?string $nom): string
{
    return FAILLES_ACTIVES ? ($nom ?? '') : e($nom);
}

// Classe Bootstrap du badge selon l'état d'un équipement
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

// Adresse d'une page de l'application (seul endroit où on écrit les chemins)
function url(string $chemin = '/'): string
{
    return $chemin;
}

// Exécute un gabarit, capture son affichage et l'insère dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $titre = ($titre !== '' ? $titre . ' | ' : '') . NOM_APPLICATION;
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}
