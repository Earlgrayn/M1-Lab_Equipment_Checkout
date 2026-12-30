<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use PDOException;

class Pret
{
    private const DUREE_MAX_JOURS = 14;

    public static function valeursVides(): array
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

    public static function trouver(int $id): array|false
    {
        $query = 'SELECT * FROM prets WHERE id = :id';
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $query = '
            SELECT *
            FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC
        ';
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    // return errorList if any
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (trim($valeurs['emprunteur']) === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        $sortie = DateTime::createFromFormat('Y-m-d', $valeurs['date_sortie']);
        $retour = DateTime::createFromFormat('Y-m-d', $valeurs['date_retour']);
        if (!$sortie) $erreurs[] = "La date de sortie est obligatoire.";
        if (!$retour) $erreurs[] = "La date de retour prévue est obligatoire.";

        if (($sortie && $retour) && ($retour < $sortie)) {
            $erreurs[] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
        } elseif (($sortie && $retour) && $sortie->diff($retour)->days > self::DUREE_MAX_JOURS) {
            $erreurs[] = "Un prêt ne peut pas dépasser " . self::DUREE_MAX_JOURS . " jours.";
        }

        $equipementId = Equipement::idParReference($valeurs['equipement']);
        if ($equipementId === null || !Equipement::estDisponible($equipementId)) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    // return newly saved pret, null if failed
    public static function enregistrer(array $valeurs): ?int
    {
        $pdo = Database::connexion();
        $equipementId = Equipement::idParReference($valeurs['equipement']);

        try {
            $pdo->beginTransaction();

            $insertLoanQuery = '
                INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)
            ';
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

            return $equipementId;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return null;
        }
    }

    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if ($pret === false) {
            return false;
        }

        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $returnLoanQuery = 'UPDATE prets SET date_retour_effective = ? WHERE id = ?';
            $stmt = $pdo->prepare($returnLoanQuery);
            $stmt->execute([date('Y-m-d'), $id]);

            $updateStatusQuery = "UPDATE equipements SET etat = 'Disponible' WHERE id = ?";
            $stmt = $pdo->prepare($updateStatusQuery);
            $stmt->execute([$pret['equipement_id']]);

            $pdo->commit();

            return true;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return false;
        }
    }
}
