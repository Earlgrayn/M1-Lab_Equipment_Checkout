<?php
  require __DIR__ . '/inc/db.php';
  require_once __DIR__ . '/inc/functions.php';

  $pdo = connecter();

  $countByStatusQuery = "
    SELECT etat, COUNT(*) AS total
    FROM equipements
    GROUP BY etat
  ";
  $rows = $pdo->query($countByStatusQuery)->fetchAll();

  $counts = [];
  foreach (array_keys(ETATS) as $etat) {
    $counts[$etat] = 0;
  }

  foreach ($rows as $row) {
    $counts[$row['etat']] = (int) $row['total'];
  }

  $titre = 'Accueil';
  $pageActive = 'index.php';
  require __DIR__ . '/inc/header.php';
?>

  <main class="container py-4">
    <h2 class="mb-4">Tableau de bord</h2>

    <div class="row g-3">
      <?php foreach ($counts as $etat => $total): ?>
        <div class="col-md-4">
          <div class="card text-center">
            <div class="card-body">
              <p class="display-5 mb-2"><?= (int) $total ?></p>
              <span class="badge rounded-pill <?= whichColor($etat) ?>"><?= e($etat) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>