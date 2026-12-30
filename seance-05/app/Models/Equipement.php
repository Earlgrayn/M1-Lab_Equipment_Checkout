<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $query = 'SELECT * FROM equipements WHERE id = :id';
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $query = '
            SELECT *
            FROM equipements
            WHERE designation LIKE :recherche
            ORDER BY reference
        ';
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':recherche' => '%' . $recherche . '%']);

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $query = "
            SELECT *
            FROM equipements
            WHERE etat = 'Disponible'
            ORDER BY reference
        ";

        return Database::connexion()->query($query)->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $query = "SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'";
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() !== false;
    }

    // count by status
    public static function decompte(): array
    {
        $query = '
            SELECT etat, COUNT(*) AS total
            FROM equipements
            GROUP BY etat
        ';
        $rows = Database::connexion()->query($query)->fetchAll();

        $compte = [];
        foreach ($rows as $row) {
            $compte[$row['etat']] = (int) $row['total'];
        }

        return $compte;
    }

    //?=== Mine
    // find E.id by E.ref basically
    public static function idParReference(string $reference): ?int
    {
        $query = 'SELECT id FROM equipements WHERE reference = :reference';
        $stmt = Database::connexion()->prepare($query);
        $stmt->execute([':reference' => $reference]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }
}
