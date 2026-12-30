<?php
const ETATS = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return ETATS[$etat] ?? 'text-bg-success';
}

/** Construct les URLs with an optional param list */
function url(string $chemin, array $parametres = []): string
{
    return $chemin . ($parametres ? '?' . http_build_query($parametres) : '');
}
