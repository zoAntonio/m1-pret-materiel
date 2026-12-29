<?php
namespace App\Models;

use App\Core\Database;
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
        $erreurs = [];
        $date_sortie = $valeurs['date_sortie'];
        $date_retour = $valeurs['date_retour'];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
        }

        if ($valeurs['email'] === '') {
            $erreurs[] = 'L\'e-mail est obligatoire.';
        } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'L\'e-mail n\'est pas valide.';
        }

        if ($date_sortie === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        } elseif (!self::dateValide($date_sortie)) {
            $erreurs[] = 'La date de sortie n\'est pas valide.';
        }

        if ($date_retour === '') {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        } elseif (!self::dateValide($date_retour)) {
            $erreurs[] = 'La date de retour prévue n\'est pas valide.';
        }

        // Ces deux règles n'ont de sens que si les deux dates sont correctes
        if (self::dateValide($date_sortie) && self::dateValide($date_retour)) {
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

    // Vrai si $date est au format AAAA-MM-JJ et existe vraiment
    private static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
