    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
          <span class="badge rounded-pill <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary" href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <h2 class="mb-4">Historique des prêts</h2>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span>
            <?= e($pret['emprunteur']) ?> ·
            <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>

            <?php if ($pret['date_retour_effective'] !== null): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php endif; ?>
          </span>

          <?php if ($pret['date_retour_effective'] === null): ?>
            <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>">
              <button class="btn btn-sm btn-outline-primary" type="submit">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
