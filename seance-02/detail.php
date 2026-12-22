<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  function whichColor($statusStringLowerCase) {
    switch ($statusStringLowerCase) {
      case 'disponible':
        return "text-bg-success";
      case 'prêté':
        return "text-bg-warning";
      case 'en panne':
        return "text-bg-danger";
      default:
        return "text-bg-success";
    }
  }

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

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <!-- <h1>Prêt de matériel</h1> -->
    <nav class="navbar navbar-expand-sm">
      <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link" href="index.php">Accueil</a>
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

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

  <footer class="mt-auto">
    <p class="text-center text-muted">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>