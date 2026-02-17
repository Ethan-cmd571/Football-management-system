<?php
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function calc_age(string $dob): int {
  $d = new DateTime($dob);
  $now = new DateTime();
  return $now->diff($d)->y;
}
