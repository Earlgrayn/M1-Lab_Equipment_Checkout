<?php

const ETATS = [
  'Disponible' => 'text-bg-success',
  'Prêté'      => 'text-bg-warning',
  'En panne'   => 'text-bg-danger',
];

function whichColor(string $etat): string {
  return ETATS[$etat] ?? 'text-bg-success';
}