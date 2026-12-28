<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            $stmt = Database::connexion()->query('SELECT * FROM equipements ORDER BY reference');
            return $stmt->fetchAll();
        }

        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
        $stmt->execute([':recherche' => "%$recherche%"]);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat ORDER BY etat');
        // FETCH_KEY_PAIR : 1re colonne = clé, 2e colonne = valeur
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
