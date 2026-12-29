<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        afficher('liste', ['q' => $q, 'equipements' => Equipement::tous($q)], 'Équipements');
    }

    // Les paramètres d'URL arrivent sous forme de chaînes
    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        afficher('detail', [
            'equipement'  => $equipement,
            'historiques' => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
