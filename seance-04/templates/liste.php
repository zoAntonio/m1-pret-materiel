<main class="container my-4">
  <h1 class="h2 mb-4">Équipements</h1>
  <form class="row g-2 mb-3" method="get" action="<?= url('/equipements') ?>">
    <div class="col-auto">
      <input type="text" class="form-control" name="q" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-primary">Rechercher</button></div>
  </form>
  <p class="small text-body-secondary">Requête exécutée : <code><?= e($sql_execute) ?></code></p>
  <?php if ($erreur_sql !== ''): ?>
    <div class="alert alert-danger">Erreur SQL : <?= e($erreur_sql) ?></div>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead>
        <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
