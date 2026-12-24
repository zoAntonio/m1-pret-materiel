<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipement_id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$equipement = $stmt->execute([$equipement_id]) ? $stmt->fetch() : null;


if($equipement === false || $equipement === null) {
    http_response_code(404);
    echo "404 -Équipement introuvable.";
    exit;
}

$stmt2 = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$historiques = $stmt2->execute([$equipement_id]) ? $stmt2->fetchAll() : [];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Afficher ou masquer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

<main>
    <div class="container my-4">
        <div class="card mb-3" style="width: 18rem;">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h5>
                    </div>
                    <div class="col text-end">
                        <span class="badge text-bg-success"><?= e($equipement['etat']) ?> </span>
                    </div>
                </div>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                  <a href="formulaire.php?id=<?= $equipement_id ?>" class="btn btn-primary">Emprunter</a>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <small class="text-body-secondary">Historique des prêts</small>
                <ul class="list-group list-group-flush">
                  <?php foreach ($historiques as $pret): ?>
                    <li class="list-group-item"><?= afficher_emprunteur($pret['emprunteur']) ?> - <?= e($pret['date_sortie']) ?> -> <?= e($pret['date_retour_prevue']) ?> (<?= $pret['date_retour_effective'] ? 'rendu le ' . e($pret['date_retour_effective']) : 'en cours' ?>)</li>
                  <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

</main>

<footer class="border-top mt-5 py-3">
    <p class="text-center text-body-secondary small mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
