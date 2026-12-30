<?php
// Fonctions d'aide à l'affichage, utilisées par les vues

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

// Valeur reçue d'un formulaire ou de l'URL, nettoyée (un tableau devient une chaîne vide)
function texte(mixed $valeur): string
{
    return is_string($valeur) ? trim($valeur) : '';
}

// Rend la vue dans la variable $contenu, puis l'insère dans la mise en page
function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', [
        'titre'  => ($titre !== '' ? $titre . ' | ' : '') . NOM_APPLICATION,
        'chemin' => parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/',
    ]);
}

// Affiche la page d'erreur avec son code HTTP et arrête le traitement
function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    Flight::halt($code, ob_get_clean());
    exit;
}
