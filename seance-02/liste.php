<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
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
        <div class="navbar-end">
            <button class="btn btn-outline-secondary" id="theme-toggle">Changer le thème</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>PC-001</td><td>Ordinateur portable</td>
            <td><span class="badge text-bg-danger">En panne</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>RT-001</td><td>Routeur Wi-Fi</td>
            <td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>DD-001</td><td>Disque dur externe</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <!-- à ajouter : 3 autres équipements -->
        </tbody>
      </table>
    </div>
  </main>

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
