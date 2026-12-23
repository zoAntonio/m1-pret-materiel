<?php
require __DIR__ . '/inc/db.php';

$title = 'Nouveau prêt | Prêt de matériel';
include __DIR__ . '/inc/header.php';


$pdo = connecter();

// Équipements disponibles pour la liste déroulante
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

// Valeurs du formulaire (vides au premier affichage)
$erreurs = [];
$emprunteur = '';
$email = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';
// Équipement présélectionné: POST si le formulaire a été envoyé, sinon ?equipement_id=N dans l'URL
$equipement_id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

// Vrai si $date est au format AAAA-MM-JJ et existe vraiment
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur  = trim($_POST['emprunteur'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques   = trim($_POST['remarques'] ?? '');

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

    // Comparaison possible car le format AAAA-MM-JJ se trie comme du texte
    if (date_valide($date_sortie) && date_valide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    // L'équipement existe-t-il et est-il vraiment disponible? (le champ peut être modifié par l'utilisateur)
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

            $pdo->commit();            // les deux requêtes ou aucune
            header('Location: detail.php?id='. $equipement_id);  // redirection vers la liste des équipements
            exit;                      // arrête le script après la redirection
        } catch (Exception $ex) {
            $pdo->rollBack();          // on annule tout
            $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
        }
    }
}
?>

<body>
  <main class="container my-4">
    <h1 class="h2 mb-4">Nouveau prêt</h1>

    <?php if (count($erreurs) > 0): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($erreurs as $msg): ?>
            <li><?= e($msg) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control"
               value="<?= e($emprunteur) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control"
               value="<?= e($email) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>"<?= (int) $eq['id'] === $equipement_id ? ' selected' : '' ?>>
              <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control"
                 value="<?= e($date_sortie) ?>" required>
        </div>
        <div class="col-md-6">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control"
                 value="<?= e($date_retour) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($remarques) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>