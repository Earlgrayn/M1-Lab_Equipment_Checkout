<?php
  $titre = $titre ?? 'Prêt de matériel';
  $pageActive = $pageActive ?? '';

  $liens = [
    'index.php' => 'Accueil',
    'liste.php' => 'Équipements',
    'formulaire.php' => 'Nouveau prêt',
  ];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-sm">
      <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <?php foreach ($liens as $fichier => $libelle): ?>
              <a class="nav-link <?= $fichier === $pageActive ? 'active' : '' ?>"
                 <?= $fichier === $pageActive ? 'aria-current="page"' : '' ?>
                 href="<?= e($fichier) ?>"><?= e($libelle) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>