<?php
const RACINE = __DIR__ . '/..';
const DB_FILE = RACINE . '/data/pret.sqlite';
const NOM_APPLICATION = 'Pret Materiel';


// Faille XSS de l'expérience de la séance 2 : mettre à false pour échapper le nom de l'emprunteur
const FAILLES_ACTIVES = true;
