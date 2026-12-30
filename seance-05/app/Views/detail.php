<main>
  <div class="container my-4">
    <div class="card mb-3" style="width: 18rem;">
      <div class="card-body">
        <div class="row">
          <div class="col">
            <h5 class="card-title"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h5>
          </div>
          <div class="col text-end">
            <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
          </div>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a href="<?= url('/prets/nouveau?id=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
        <?php endif; ?>
      </div>
      <div class="card-footer">
        <small class="text-body-secondary">Historique des prêts</small>
        <ul class="list-group list-group-flush">
          <?php foreach ($historiques as $pret): ?>
            <li class="list-group-item">
              <?= afficher_emprunteur($pret['emprunteur']) ?> - <?= e($pret['date_sortie']) ?> -> <?= e($pret['date_retour_prevue']) ?>
              <?php if ($pret['date_retour_effective']): ?>
                (rendu le <?= e($pret['date_retour_effective']) ?>)
              <?php else: ?>
                (en cours)
                <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" class="d-inline">
                  <button type="submit" class="btn btn-sm btn-outline-success">Marquer comme rendu</button>
                </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</main>
