<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Validateur;
use DateTime;
use Exception;

class Pret
{
    private const DUREE_MAX_JOURS = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Historique des prêts d'un équipement, du plus récent au plus ancien
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Renvoie la liste des erreurs (vide si les valeurs sont valides)
    public static function valider(array $valeurs): array
    {
        $date_sortie = $valeurs['date_sortie'];
        $date_retour = $valeurs['date_retour'];

        // Contrôles simples de chaque champ
        $erreurs = (new Validateur())
            ->obligatoire($valeurs['emprunteur'], 'Le nom de l\'emprunteur')
            ->obligatoire($valeurs['email'], 'L\'e-mail')
            ->email($valeurs['email'], 'L\'e-mail')
            ->obligatoire($date_sortie, 'La date de sortie')
            ->date($date_sortie, 'La date de sortie')
            ->obligatoire($date_retour, 'La date de retour prévue')
            ->date($date_retour, 'La date de retour prévue')
            ->erreurs();

        // Ces deux règles n'ont de sens que si les deux dates sont correctes
        if (Validateur::estDate($date_sortie) && Validateur::estDate($date_retour)) {
            if ($date_retour < $date_sortie) {
                $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
            } elseif ((new DateTime($date_sortie))->diff(new DateTime($date_retour))->days > self::DUREE_MAX_JOURS) {
                $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX_JOURS . ' jours.';
            }
        }

        // L'équipement existe-t-il et est-il vraiment disponible? (le champ peut être modifié)
        if (!Equipement::estDisponible($valeurs['equipement_id'])) {
            $erreurs[] = 'L\'équipement sélectionné n\'est pas disponible.';
        }

        return $erreurs;
    }

    // Insère le prêt et passe l'équipement à « Prêté », dans une seule transaction
    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            )->execute([
                ':equipement_id' => $valeurs['equipement_id'],
                ':emprunteur'    => $valeurs['emprunteur'],
                ':email'         => $valeurs['email'],
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => $valeurs['remarques'],
            ]);

            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id")
                ->execute([':id' => $valeurs['equipement_id']]);

            $pdo->commit();
        } catch (Exception $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    // Note le retour et repasse l'équipement à « Disponible », dans une seule transaction
    public static function rendre(int $id): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id')
                ->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $pdo->prepare("UPDATE equipements SET etat = 'Disponible'
                           WHERE id = (SELECT equipement_id FROM prets WHERE id = :id)")
                ->execute([':id' => $id]);

            $pdo->commit();
        } catch (Exception $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
}
