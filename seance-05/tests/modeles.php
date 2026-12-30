<?php
// La base temporaire doit être choisie AVANT la configuration
$temp_file = tempnam(sys_get_temp_dir(), 'ModelsTest');
define('DB_FILE', $temp_file);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK     $message\n";
        return;
    }
    echo "ÉCHEC  $message\n";
    $echecs++;
}

try {
    Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

    // Lecture des équipements
    $tous = Equipement::tous();
    verifier(count($tous) === 4 && $tous[0]['reference'] === 'CA-007', 'tous sans recherche : 4 équipements triés par référence');

    $trouves = Equipement::tous('rasp');
    verifier(count($trouves) === 1 && $trouves[0]['reference'] === 'RP-003', 'tous avec recherche : seul le Raspberry');

    $equipement = Equipement::trouver(1);
    verifier($equipement !== false && $equipement['reference'] === 'VP-001', 'trouver un identifiant existant');
    verifier(Equipement::trouver(999) === false, 'trouver un identifiant inexistant');
    verifier(count(Equipement::disponibles()) === 2, 'disponibles : 2 équipements');

    // Validation
    $valide = [
        'emprunteur'    => 'Test',
        'email'         => 'test@example.com',
        'date_sortie'   => '2027-01-04',
        'date_retour'   => '2027-01-06',
        'remarques'     => '',
        'equipement_id' => 1,
    ];
    verifier(Pret::valider($valide) === [], 'valider : cas valide, aucune erreur');
    verifier(
        Pret::valider(['email' => 'pas-un-email'] + $valide) === ['L\'e-mail n\'est pas valide.'],
        'valider : e-mail invalide'
    );
    verifier(
        Pret::valider(['equipement_id' => 2] + $valide) === ['L\'équipement sélectionné n\'est pas disponible.'],
        'valider : équipement déjà prêté'
    );

    // Durée maximale : du 4 au 18 janvier = 14 jours, au 19 = 15 jours
    verifier(Pret::valider(['date_retour' => '2027-01-18'] + $valide) === [], 'valider : 14 jours acceptés');
    verifier(
        Pret::valider(['date_retour' => '2027-01-19'] + $valide) === ['Un prêt ne peut pas dépasser 14 jours.'],
        'valider : 15 jours refusés'
    );

    $vide = ['emprunteur' => '', 'email' => '', 'date_sortie' => '', 'date_retour' => ''] + $valide;
    verifier(count(Pret::valider($vide)) === 4, 'valider : formulaire vide, une erreur par champ obligatoire');

    // Prêt puis retour
    Pret::enregistrer($valide);
    verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer : l\'équipement passe à « Prêté »');

    // Le nouveau prêt est le plus récent, donc le premier de l'historique
    $pret = Pret::deEquipement(1)[0];
    Pret::rendre($pret['id']);
    verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre : retour à « Disponible »');
    verifier(Pret::trouver($pret['id'])['date_retour_effective'] === date('Y-m-d'), 'rendre : date de retour enregistrée');
} catch (Throwable $erreur) {
    verifier(false, 'erreur inattendue : ' . $erreur->getMessage());
}

// Nettoyage : fermer la connexion avant de supprimer le fichier
Database::fermer();
unlink($temp_file);

echo $echecs === 0 ? "Tous les tests sont réussis.\n" : "$echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
