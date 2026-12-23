    <h2 class="mb-4">Tableau de bord</h2>

    <div class="row g-3">
      <?php foreach ($counts as $etat => $total): ?>
        <div class="col-md-4">
          <div class="card text-center">
            <div class="card-body">
              <p class="display-5 mb-2"><?= (int) $total ?></p>
              <span class="badge rounded-pill <?= classe_etat($etat) ?>"><?= e($etat) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
