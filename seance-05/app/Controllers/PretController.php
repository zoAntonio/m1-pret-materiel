<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Exception;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '', 'email' => '', 'date_sortie' => '',
            'date_retour' => '', 'remarques' => '',
            'equipement_id' => (int) $this->request->get('id'),
        ];

        $this->afficherFormulaire($valeurs, []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'    => $this->request->post('emprunteur'),
            'email'         => $this->request->post('email'),
            'date_sortie'   => $this->request->post('date_sortie'),
            'date_retour'   => $this->request->post('date_retour'),
            'remarques'     => $this->request->post('remarques'),
            'equipement_id' => (int) $this->request->post('id'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (count($erreurs) === 0) {
            try {
                Pret::enregistrer($valeurs);
                $this->rediriger('/equipements/' . $valeurs['equipement_id']);
            } catch (Exception $ex) {
                $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
            }
        }

        $this->afficherFormulaire($valeurs, $erreurs);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }

        try {
            Pret::rendre($id);
        } catch (Exception $ex) {
            $this->erreur(500, 'Erreur lors du retour du prêt.');
        }

        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}
