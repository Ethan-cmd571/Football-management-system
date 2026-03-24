<?php
function h($value): string {
  return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function calc_age(string $dob): int {
  $birth = new DateTime($dob);
  $today = new DateTime();
  return $today->diff($birth)->y;
}

function photo_src(array $player): string {
  $path = !empty($player['photo']) ? $player['photo'] : 'assets/img/default-player.png';
  return APP_BASE . '/' . ltrim($path, '/');
}

function availability_badge_class(string $availability): string {
  return match ($availability) {
    'available' => 'success',
    'injured' => 'danger',
    default => 'warning',
  };
}
