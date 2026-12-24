<?php

// Vrai si $date est au format AAAA-MM-JJ et existe vraiment
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function equipements_disponibles(): array
{
    return connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
}

function action_accueil(): void
{
    $stats = connecter()->query('SELECT COUNT(*) AS nb, etat FROM equipements GROUP BY etat ORDER BY etat')->fetchAll();
    vue('accueil', ['stats' => $stats], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');
    $sql_execute = '';
    $erreur_sql = '';
    $equipements = [];

    try {
        if (FAILLES_ACTIVES) {
            // Expérience A: requête CONCATÉNÉE (vulnérable à l'injection SQL)
            $sql_execute = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
            $equipements = $pdo->query($sql_execute)->fetchAll();
        } else {
            $sql_execute = 'SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference';
            $stmt = $pdo->prepare($sql_execute);
            $stmt->execute(['%' . $q . '%']);
            $equipements = $stmt->fetchAll();
        }
    } catch (PDOException $ex) {
        $erreur_sql = $ex->getMessage();
    }

    vue('liste', compact('q', 'sql_execute', 'erreur_sql', 'equipements'), 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $historiques = $stmt->fetchAll();

    vue('detail', compact('equipement', 'historiques'), $equipement['designation']);
}

function afficher_formulaire(array $valeurs, array $erreurs): void
{
    vue('formulaire', [
        'equipements' => equipements_disponibles(),
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
    ], 'Nouveau prêt');
}

function valeurs_vides(): array
{
    return [
        'emprunteur' => '', 'email' => '', 'date_sortie' => '',
        'date_retour' => '', 'remarques' => '', 'equipement_id' => 0,
    ];
}

function action_formulaire(): void
{
    $valeurs = valeurs_vides();
    $valeurs['equipement_id'] = (int) ($_GET['id'] ?? 0);
    afficher_formulaire($valeurs, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $erreurs = [];
    $valeurs = [
        'emprunteur'    => trim($_POST['emprunteur'] ?? ''),
        'email'         => trim($_POST['email'] ?? ''),
        'date_sortie'   => trim($_POST['date_sortie'] ?? ''),
        'date_retour'   => trim($_POST['date_retour'] ?? ''),
        'remarques'     => trim($_POST['remarques'] ?? ''),
        'equipement_id' => (int) ($_POST['id'] ?? 0),
    ];
    ['emprunteur' => $emprunteur, 'email' => $email, 'date_sortie' => $date_sortie,
     'date_retour' => $date_retour, 'remarques' => $remarques, 'equipement_id' => $equipement_id] = $valeurs;

    if ($emprunteur === '') {
        $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
    }

    if ($email === '') {
        $erreurs[] = 'L\'e-mail est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'e-mail n\'est pas valide.';
    }

    if ($date_sortie === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    } elseif (!date_valide($date_sortie)) {
        $erreurs[] = 'La date de sortie n\'est pas valide.';
    }

    if ($date_retour === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    } elseif (!date_valide($date_retour)) {
        $erreurs[] = 'La date de retour prévue n\'est pas valide.';
    }

    if (date_valide($date_sortie) && date_valide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    // L'équipement existe-t-il et est-il vraiment disponible? (le champ peut être modifié)
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = ?');
    $stmt->execute([$equipement_id, 'Disponible']);
    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = 'L\'équipement sélectionné n\'est pas disponible.';
    }

    if (count($erreurs) === 0) {
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);

            $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?')
                ->execute(['Prêté', $equipement_id]);

            $pdo->commit();
            rediriger('/equipements/' . $equipement_id);
        } catch (Exception $ex) {
            $pdo->rollBack();
            $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
        }
    }

    afficher_formulaire($valeurs, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt est déjà rendu.');
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?')
            ->execute([date('Y-m-d'), $id]);
        $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?')
            ->execute(['Disponible', $pret['equipement_id']]);
        $pdo->commit();
    } catch (Exception $ex) {
        $pdo->rollBack();
        erreur(500, 'Erreur lors du retour du prêt.');
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}
