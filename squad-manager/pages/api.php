<?php
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

function json_in(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
  exit;
}

try {
  $data = json_in();
  $action = $data['action'] ?? '';

  if ($action === 'moveTeam') {
    $playerId = (int)($data['playerId'] ?? 0);
    $team = $data['team'] ?? '';
    if ($playerId <= 0 || !in_array($team, ['main', 'academy'], true)) {
      throw new Exception('Invalid request');
    }

    $stmt = db()->prepare("UPDATE players SET team = :team WHERE id = :id");
    $stmt->execute([':team' => $team, ':id' => $playerId]);

    echo json_encode(['ok' => true]);
    exit;
  }

  if ($action === 'deletePlayer') {
    $playerId = (int)($data['playerId'] ?? 0);
    if ($playerId <= 0) {
      throw new Exception('Invalid player');
    }

    $stmt = db()->prepare("SELECT photo FROM players WHERE id = :id");
    $stmt->execute([':id' => $playerId]);
    $player = $stmt->fetch();

    if ($player && !empty($player['photo'])) {
      $file = __DIR__ . '/../' . $player['photo'];
      if (is_file($file)) {
        @unlink($file);
      }
    }

    $stmt = db()->prepare("DELETE FROM players WHERE id = :id");
    $stmt->execute([':id' => $playerId]);

    echo json_encode(['ok' => true]);
    exit;
  }

  throw new Exception('Unknown action');
} catch (Throwable $e) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
