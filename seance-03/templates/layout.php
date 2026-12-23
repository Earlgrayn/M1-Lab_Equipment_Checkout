<?php
  $chemin = chemin_courant();

  $liens = [
    '/'              => 'Accueil',
    '/equipements'   => 'Équipements',
    '/prets/nouveau' => 'Nouveau prêt',
  ];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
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
            <?php foreach ($liens as $lien => $libelle):
              $actif  = $lien === '/' ? $chemin === '/' : str_starts_with($chemin, $lien);
              $classe = $actif ? 'nav-link active' : 'nav-link';
              $aria   = $actif ? 'aria-current="page"' : '';
            ?>
              <a class="<?= $classe ?>" <?= $aria ?> href="<?= e(url($lien)) ?>"><?= e($libelle) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <?php if ($flash !== null): ?>
      <div class="alert alert-success"><?= e($flash) ?></div>
    <?php endif; ?>

    <?= $contenu ?>
  </main>

  <footer class="mt-auto">
    <p class="text-center text-muted">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
