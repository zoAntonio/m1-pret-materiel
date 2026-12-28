<main>
  <div class="container my-4">
    <h1>Bienvenue sur le site de prêt de matériel</h1>
  </div>

  <div class="card-body container my-4">
    <div class="row">
      <?php foreach ($stats as $st): ?>
        <div class="col-auto">
          <div class="card text-center" style="width: 18rem;">
            <h3><?= e($st['etat']) ?></h3>
            <p><span class="badge bg-primary"><?= e((string) $st['nb']) ?></span> équipements</p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
