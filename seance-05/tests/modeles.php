<?php
$dossierTemp = __DIR__ . '/tmp';
if (!is_dir($dossierTemp)) {
    mkdir($dossierTemp);
}
define('DB_FILE', $dossierTemp . '/pret_test.sqlite');
if (is_file(DB_FILE)) {
    unlink(DB_FILE);
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$total = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $total, $echecs;

    $total++;
    if ($condition) {
        echo "OK     $message\n";
    } else {
        $echecs++;
        echo "ÉCHEC  $message\n";
    }
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$valeurs = [
    'emprunteur' => 'Test',
    'email' => 'test@example.com',
    'equipement' => 'VP-001',
    'date_sortie' => '2026-12-30',
    'date_retour' => '2027-01-05',
    'remarques' => '',
];

//?=== Equipement
verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 équipements');
verifier(Equipement::tous()[0]['reference'] === 'CA-007', 'tous() est trié par référence');
verifier(count(Equipement::tous('Rasp')) === 1, 'tous("Rasp") renvoie 1 équipement');
verifier(Equipement::tous('zzz') === [], 'tous("zzz") ne renvoie rien');
verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'trouver(1) renvoie VP-001');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');
verifier(Equipement::estDisponible(1) && !Equipement::estDisponible(2), 'estDisponible() vrai pour 1 et faux pour 2 (prêté)');
verifier(Equipement::decompte() == ['Disponible' => 2, 'Prêté' => 1, 'En panne' => 1], 'decompte() compte les équipements par état');

//?=== Pret::valider
verifier(Pret::valider($valeurs) === [], 'valider() accepte un cas valide');
verifier(count(Pret::valider([...$valeurs, 'email' => 'pas-un-email'])) === 1, 'valider() refuse un e-mail invalide');
verifier(count(Pret::valider([...$valeurs, 'equipement' => 'PC-014'])) === 1, 'valider() refuse un équipement déjà prêté');
verifier(count(Pret::valider([...$valeurs, 'date_retour' => '2026-12-01'])) === 1, 'valider() refuse un retour avant la sortie');
verifier(Pret::valider([...$valeurs, 'date_retour' => '2027-01-13']) === [], 'valider() accepte un prêt de 14 jours');
verifier(count(Pret::valider([...$valeurs, 'date_retour' => '2027-01-14'])) === 1, 'valider() refuse un prêt de 15 jours');

//?=== Pret::enregistrer puis rendre
$equipementId = Pret::enregistrer($valeurs);
verifier($equipementId === 1, 'enregistrer() renvoie l\'id de l\'équipement');
verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() passe l\'équipement à Prêté');
verifier(count(Pret::deEquipement(1)) === 3, 'deEquipement(1) contient le nouveau prêt');
verifier(count(Pret::valider($valeurs)) === 1, 'valider() refuse maintenant VP-001, devenu prêté');

$nouveauPret = Pret::deEquipement(1)[0];
verifier(Pret::rendre($nouveauPret['id']), 'rendre() réussit');
verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() remet l\'équipement à Disponible');
verifier(Pret::trouver($nouveauPret['id'])['date_retour_effective'] !== null, 'rendre() renseigne la date de retour effective');
verifier(!Pret::rendre(9999), 'rendre() renvoie false pour un prêt inconnu');

//?=== Le fichier ne peut pas être supprimé tant que la connexion est ouverte
$propriete = new ReflectionProperty(Database::class, 'pdo');
$propriete->setValue(null, null);
unlink(DB_FILE);
rmdir($dossierTemp);

echo "\n" . ($total - $echecs) . "/$total vérifications réussies\n";
exit($echecs > 0 ? 1 : 0);
