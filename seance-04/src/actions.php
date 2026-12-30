<?php
function getEquipement(PDO $pdo, int $id): ?array
{
    $query = "SELECT * FROM equipements WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    return $equipement === false ? null : $equipement;
}

function getLoanHistory(PDO $pdo, int $equipmentId): array
{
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

function getAvailableEquipments(PDO $pdo): array
{
    $query = "
        SELECT *
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ";

    return $pdo->query($query)->fetchAll();
}

function getEquipementIdFromRef(PDO $pdo, string $reference): ?int
{
    $query = "SELECT id FROM equipements WHERE reference = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$reference]);
    $id = $stmt->fetchColumn();

    return $id === false ? null : (int) $id;
}

function valeurs_vides(): array
{
    return [
        'emprunteur' => '',
        'email' => '',
        'equipement' => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ];
}

function validate(PDO $pdo, array $data): array
{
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

function action_accueil(): void
{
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

    vue('accueil', ['counts' => $counts], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = $_GET['q'] ?? '';
    $searchQuery = "
        SELECT *
        FROM equipements
        WHERE designation
        LIKE ?
        ORDER BY reference
    ";
    $stmt = $pdo->prepare($searchQuery);
    $stmt->execute(['%' . $q . '%']);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $equipement = getEquipement($pdo, $id);
    if ($equipement === null) {
        erreur(404, 'Équipement introuvable.');
    }

    $prets = getLoanHistory($pdo, $equipement['id']);

    vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail');
}

function action_formulaire(): void
{
    $pdo = connecter();

    $equipements = getAvailableEquipments($pdo);
    $valeurs = valeurs_vides();

    $presel = (int) ($_GET['equipement'] ?? 0);
    foreach ($equipements as $eq) {
        if ((int) $eq['id'] === $presel) {
            $valeurs['equipement'] = $eq['reference'];
        }
    }

    vue('formulaire', ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => []], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = valeurs_vides();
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

            message_flash('Prêt enregistré.');
            rediriger('/equipements/' . $equipementId);
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }
    }

    vue('formulaire', [
        'equipements' => getAvailableEquipments($pdo),
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $getLoanQuery = "SELECT * FROM prets WHERE id = ?";
    $stmt = $pdo->prepare($getLoanQuery);
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    try {
        $pdo->beginTransaction();

        $returnLoanQuery = "UPDATE prets SET date_retour_effective = ? WHERE id = ?";
        $stmt = $pdo->prepare($returnLoanQuery);
        $stmt->execute([date('Y-m-d'), $id]);

        $updateStatusQuery = "UPDATE equipements SET etat = 'Disponible' WHERE id = ?";
        $stmt = $pdo->prepare($updateStatusQuery);
        $stmt->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, "Erreur lors de l'enregistrement du retour.");
    }

    message_flash('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}
