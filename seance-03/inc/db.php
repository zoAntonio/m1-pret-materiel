<?php
// PARTIE 6 (local uniquement): true = failles volontaires (injection SQL + XSS), false = versions corrigées
const FAILLES_ACTIVES = true;

const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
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
