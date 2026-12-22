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

  //?=== Form validation
  $erreurs = [];
  $valeurs = [
    'emprunteur' => '', 
    'email' => '', 
    'equipement' => '',
    'date_sortie' => '', 
    'date_retour' => '', 
    'remarques' => ''
  ];

  function validate(PDO $pdo, array $data): array {
    $erreurs = [];

    if (trim($data['emprunteur']) === '') {
      $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
      $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie = DateTime::createFromFormat('Y-m-d', $data['date_sortie']);
    $retour = DateTime::createFromFormat('Y-m-d', $data['date_retour']);
    if (!$sortie) $erreurs[] = "La date de sortie est obligatoire.";
    if (!$retour) $erreurs[] = "La date de retour prévue est obligatoire.";

    if (($sortie && $retour) && ($retour < $sortie)) {
      $erreurs[] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
    }

    $query = "
      SELECT 1 
      FROM equipements 
      WHERE reference = ? 
      AND etat = 'Disponible'
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$data['equipement']]);
    if (!$stmt->fetch()) {
      $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    return $erreurs;
  }

  function getEquipementIdFromRef(PDO $pdo, string $reference): ?int {
    $stmt = $pdo->prepare("SELECT id FROM equipements WHERE reference = ?");
    $stmt->execute([$reference]);
    $id = $stmt->fetchColumn();

    return $id === false ? null : (int) $id;
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($valeurs) as $champ) {
      $valeurs[$champ] = $_POST[$champ] ?? '';
    }
    $erreurs = validate($pdo, $valeurs);

    if (!$erreurs) {
      try {
        $pdo->beginTransaction();

        $equipementId = getEquipementIdFromRef($pdo, $valeurs['equipement']);

        $insertLoanQuery = "
          INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
          VALUES (?, ?, ?, ?, ?, ?)
        ";
        $stmt = $pdo->prepare($insertLoanQuery);
        $stmt->execute([
          $equipementId,
          trim($valeurs['emprunteur']),
          $valeurs['email'],
          $valeurs['date_sortie'],
          $valeurs['date_retour'],
          trim($valeurs['remarques']) !== '' ? $valeurs['remarques'] : null,
        ]);

        $updateStatusQuery = "UPDATE equipements SET etat = 'Prêté' WHERE id = ?";
        $stmt = $pdo->prepare($updateStatusQuery);
        $stmt->execute([$equipementId]);

        $pdo->commit();
        header('Location: detail.php?id='.$equipementId);
        exit;
      } catch (PDOException $ex) {
        $pdo->rollBack();
        $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
      }
    }
  }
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
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <h2 class="mb-4">Nouveau prêt</h2>

    <?php if ($erreurs): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="#" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" 
          value="<?= e($valeurs['emprunteur']) ?>"
          required
        >
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" 
          value="<?= e($valeurs['email']) ?>" 
          required
        >
      </div>

      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <?php foreach ($equipements as $eq): 
            $selected = $valeurs['equipement'] !== ''
              ? $eq['reference'] === $valeurs['equipement']
              : (int) $eq['id'] === $id;
          ?>
            <option value="<?= e($eq['reference']) ?>" <?= $selected ? 'selected' : '' ?>>
              <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" 
            value="<?= e($valeurs['date_sortie']) ?>" 
            required
          >
        </div>
        <div class="col-md-6">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" 
            value="<?= e($valeurs['date_retour']) ?>" 
            required
          >
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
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