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
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="mb-0">VP-001 · Vidéoprojecteur</h2>
          <span class="badge rounded-pill text-bg-success">Disponible</span>
        </div>
        <p class="mb-3">Salle B12 · acheté en 2023</p>
        <a class="btn btn-primary" href="formulaire.html">Emprunter</a>
      </div>
    </div>

    <h2 class="mb-4">Historique des prêts</h2>
    <ul class="list-group">
      <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
      <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="mt-auto">
    <p class="text-center text-muted">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>