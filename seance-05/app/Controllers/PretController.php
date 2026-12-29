<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Exception;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '', 'email' => '', 'date_sortie' => '',
            'date_retour' => '', 'remarques' => '',
            'equipement_id' => (int) texte(Flight::request()->query->id),
        ];

        $this->afficherFormulaire($valeurs, []);
    }

    public function enregistrer(): void
    {
        $data = Flight::request()->data;
        $valeurs = [
            'emprunteur'    => texte($data->emprunteur),
            'email'         => texte($data->email),
            'date_sortie'   => texte($data->date_sortie),
            'date_retour'   => texte($data->date_retour),
            'remarques'     => texte($data->remarques),
            'equipement_id' => (int) texte($data->id),
        ];

        $erreurs = Pret::valider($valeurs);

        if (count($erreurs) === 0) {
            try {
                Pret::enregistrer($valeurs);
                Flight::redirect(url('/equipements/' . $valeurs['equipement_id']));
                return;
            } catch (Exception $ex) {
                $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
            }
        }

        $this->afficherFormulaire($valeurs, $erreurs);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt est déjà rendu.');
        }

        try {
            Pret::rendre($id);
        } catch (Exception $ex) {
            erreur(500, 'Erreur lors du retour du prêt.');
        }

        Flight::redirect(url('/equipements/' . $pret['equipement_id']));
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}
