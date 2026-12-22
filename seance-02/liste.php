<?php
  require __DIR__ . '/inc/db.php';
  require_once __DIR__ . '/inc/functions.php';

  $pdo = connecter();

  $fetchEquipmentsQuery = "SELECT * FROM equipements ORDER BY reference";
  $equipements = $pdo->query($fetchEquipmentsQuery)->fetchAll();

  $q = $_GET['q'] ?? '';
  $searchQuery = "
    SELECT * 
    FROM equipements 
    WHERE designation 
    LIKE '%" . $q . "%' 
    ORDER BY reference
  ";
  $equipements = $pdo->query($searchQuery)->fetchAll();
  echo("===> Search: " . $searchQuery);

  $titre = 'Équipements';
  $pageActive = 'liste.php';
  require __DIR__ . '/inc/header.php';
?>

  <main class="container py-4">
    <h2 class="mb-4">Équipements</h2>
    <?php if(count($equipements) == 0): ?>
      <p>Aucun équipement</p>
    <?php else: ?>
      <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>">
        <button type="submit">Rechercher</button>
      </form>

      <div class="border rounded-3 overflow-auto">
        <table class="table table-striped table-hover mb-0">
          <thead>
            <tr>
              <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): 
              $status = e($eq['etat']);
            ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge rounded-pill <?=whichColor(strtolower($status))?>"><?= $status ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>