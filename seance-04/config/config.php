<?php
const RACINE = __DIR__ . '/..';
// tests/modeles.php définit DB_FILE avant, pour ne pas toucher la vraie base
defined('DB_FILE') || define('DB_FILE', RACINE . '/data/pret.sqlite');
const NOM_APPLICATION = 'Pret Materiel';


// Faille XSS de l'expérience de la séance 2 : mettre à false pour échapper le nom de l'emprunteur
const FAILLES_ACTIVES = true;
