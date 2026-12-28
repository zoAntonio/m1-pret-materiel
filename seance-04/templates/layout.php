<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Afficher ou masquer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link<?= str_starts_with($chemin, '/equipements') ? ' active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link<?= $chemin === '/prets/nouveau' ? ' active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            </li>
          </ul>
        </div>
        <div class="navbar-end">
          <button class="btn btn-outline-secondary" id="theme-toggle">Changer le thème</button>
        </div>
      </div>
    </nav>
  </header>

  <?= $contenu ?>

  <footer class="border-top mt-5 py-3">
    <p class="text-center text-body-secondary small mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const racine = document.documentElement;
    const bouton = document.getElementById('theme-toggle');
    racine.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    bouton.addEventListener('click', () => {
      const suivant = racine.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      racine.setAttribute('data-bs-theme', suivant);
      localStorage.setItem('theme', suivant);
    });
  </script>
</body>
</html>
