<?php
namespace App\Core;

use DateTime;

// Règles de validation réutilisables. Les erreurs s'accumulent dans l'objet.
class Validateur
{
    private array $erreurs = [];

    public function obligatoire(string $valeur, string $libelle): self
    {
        if ($valeur === '') {
            $this->erreurs[] = "$libelle est obligatoire.";
        }
        return $this;
    }

    // Un champ vide est laissé à la règle « obligatoire »
    public function email(string $valeur, string $libelle): self
    {
        if ($valeur !== '' && !filter_var($valeur, FILTER_VALIDATE_EMAIL)) {
            $this->erreurs[] = "$libelle n'est pas valide.";
        }
        return $this;
    }

    public function date(string $valeur, string $libelle): self
    {
        if ($valeur !== '' && !self::estDate($valeur)) {
            $this->erreurs[] = "$libelle n'est pas valide.";
        }
        return $this;
    }

    public function erreurs(): array
    {
        return $this->erreurs;
    }

    // Vrai si $valeur est au format AAAA-MM-JJ et existe vraiment
    public static function estDate(string $valeur): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $valeur);
        return $d !== false && $d->format('Y-m-d') === $valeur;
    }
}
