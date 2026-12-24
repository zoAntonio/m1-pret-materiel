<main class="container my-4">
  <h1 class="h2">Erreur <?= (int) $code ?></h1>
  <div class="alert alert-danger"><?= e($message) ?></div>
  <a href="<?= url('/') ?>" class="btn btn-primary">Retour à l'accueil</a>
</main>
