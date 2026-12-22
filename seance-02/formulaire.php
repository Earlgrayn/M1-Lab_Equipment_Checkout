<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  $fetchEquipmentQuery = "
    SELECT * 
    FROM equipements
    WHERE etat = 'Disponible'
    ORDER BY reference
  ";
  $equipements = $pdo->query($fetchEquipmentQuery)->fetchAll();

  $id = (int) ($_GET['equipement'] ?? 0);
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
            <a class="nav-link" href="index.html">Accueil</a>
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <h2 class="mb-4">Nouveau prêt</h2>
    <form action="#" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= e($eq['reference']) ?>" <?= (int) $eq['id'] === $id ? 'selected':'' ?>>
              <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
      </div>

      <div class="text-center">
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
      </div>
    </form>
  </main>

  <footer class="mt-auto">
    <p class="text-center text-muted">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>