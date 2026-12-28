<?php
require __DIR__ . '/config/config.php';
require RACINE . '/app/autoload.php';

use App\Models\Equipement;

$equipements = Equipement::tous();
print_r($equipements);