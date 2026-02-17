<?php
require_once __DIR__ . "/../includes/db.php";

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

function json_in(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

try {
  if ($method === 'POST') {
    $data = json_in();
    $action = $data['action'] ?? '';

      if ($action === 'deletePlayer') {
      $playerId = (int)($data['playerId'] ?? 0);
      if ($playerId <= 0) throw new Exception("Invalid player");

      $stmt = db()->prepare("DELETE FROM players WHERE id = :id");
      $stmt->execute([':id' => $playerId]);

      echo json_encode(['ok' => true]);
      exit;
    }


    if ($action === 'moveTeam') {
      $playerId = (int)($data['playerId'] ?? 0);
      $team = $data['team'] ?? '';
      if (!in_array($team, ['main','academy'], true)) throw new Exception("Invalid team");

      $stmt = db()->prepare("UPDATE players SET team = :team WHERE id = :id");
      $stmt->execute([':team' => $team, ':id' => $playerId]);

      echo json_encode(['ok' => true]);
      exit;
    }

    if ($action === 'saveLineup') {
      $team = $data['team'] ?? 'main';
      $name = trim($data['name'] ?? 'Lineup');
      $formation = trim($data['formation'] ?? '4-3-3');
      $slots = $data['slots'] ?? [];

      if (!in_array($team, ['main','academy'], true)) throw new Exception("Invalid team");
      if (!is_array($slots)) throw new Exception("Invalid slots");

      $pdo = db();
      $pdo->beginTransaction();

      $stmt = $pdo->prepare("INSERT INTO lineups (team, name, formation) VALUES (:team, :name, :formation)");
      $stmt->execute([':team'=>$team, ':name'=>$name, ':formation'=>$formation]);
      $lineupId = (int)$pdo->lastInsertId();

      $stmtSlot = $pdo->prepare("INSERT INTO lineup_slots (lineup_id, slot_code, player_id)
        VALUES (:lineup_id, :slot_code, :player_id)
        ON DUPLICATE KEY UPDATE player_id = VALUES(player_id)");

      foreach ($slots as $slotCode => $playerId) {
        $stmtSlot->execute([
          ':lineup_id' => $lineupId,
          ':slot_code' => $slotCode,
          ':player_id' => $playerId ? (int)$playerId : null
        ]);
      }

      $pdo->commit();
      echo json_encode(['ok' => true, 'lineupId' => $lineupId]);
      exit;
    }

    throw new Exception("Unknown action");
  }

  echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
} catch (Throwable $e) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
