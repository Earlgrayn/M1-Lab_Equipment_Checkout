    <h2 class="mb-4">Équipements</h2>

    <form method="get" action="<?= e(url('/equipements')) ?>" class="mb-4">
      <div class="input-group">
        <input class="form-control" type="text" name="q" value="<?= e($q) ?>"
               placeholder="Rechercher une désignation" aria-label="Rechercher une désignation">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </div>
    </form>

    <?php if (count($equipements) == 0): ?>
      <p>Aucun équipement</p>
    <?php else: ?>
      <div class="border rounded-3 overflow-auto">
        <table class="table table-striped table-hover mb-0">
          <thead>
            <tr>
              <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge rounded-pill <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
