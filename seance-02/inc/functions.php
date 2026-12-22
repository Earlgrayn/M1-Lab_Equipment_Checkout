<?php
function whichColor($statusStringLowerCase) {
  switch ($statusStringLowerCase) {
    case 'disponible':
      return "text-bg-success";
    case 'prêté':
      return "text-bg-warning";
    case 'en panne':
      return "text-bg-danger";
    default:
      return "text-bg-success";
  }
}