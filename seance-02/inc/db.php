<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('___:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::___);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::___);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}