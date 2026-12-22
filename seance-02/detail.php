<?php
  require __DIR__ . '/inc/db.php';
  require_once __DIR__ . '/inc/functions.php';

  $pdo = connecter();

  function getEquipement(PDO $pdo, int $id) {
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    return $equipement === false ? null : $equipement;
  }
  
  $id = (int) ($_GET['id'] ?? 0);
  $equipement = getEquipement($pdo, $id);

  if ($equipement === null) {
    http_response_code(404);
  }

  function getLoanHistory(PDO $pdo, int $equipmentId): array {
    $query = "
      SELECT *
      FROM prets
      WHERE equipement_id = ?
      ORDER BY date_sortie DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$equipmentId]);

    return $stmt->fetchAll();
  }
  $prets = $equipement !== null ? getLoanHistory($pdo, $equipement['id']) : [];

  $titre = 'Détail';
  $pageActive = 'liste.php';
  require __DIR__ . '/inc/header.php';
?>

  <main class="container py-4">
    <?php if ($equipement === null): ?>
      <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: $status = e($equipement['etat']); ?>
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge rounded-pill <?=whichColor(strtolower($status))?>"><?= $status ?></span>
          </div>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="mb-4">Historique des prêts</h2>
      <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
          <li class="list-group-item">
            <?= e($pret['emprunteur']) ?> ·
            <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>

            <?php if ($pret['date_retour_effective'] !== null): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>