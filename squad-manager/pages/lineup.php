<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$team = $_GET['team'] ?? 'main';
if (!in_array($team, ['main','academy'], true)) $team = 'main';

$stmt = db()->prepare("SELECT id, first_name, last_name, position_primary, availability FROM players WHERE team = :team ORDER BY position_primary, last_name");
$stmt->execute([':team' => $team]);
$players = $stmt->fetchAll();

$pageTitle = "Lineup Builder (" . strtoupper($team) . ")";
require_once __DIR__ . "/../includes/header.php";
?>

<div class="row g-3">
  <div class="col-12 col-xxl-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Players</h5>
        <input class="form-control mb-2" id="playerSearch" placeholder="Search player...">

        <div class="list-group small" id="playerList" style="max-height: 70vh; overflow:auto;">
          <?php foreach ($players as $pl): ?>
            <div class="list-group-item d-flex justify-content-between align-items-center player-item"
                 draggable="true"
                 data-player-id="<?= (int)$pl['id'] ?>"
                 data-player-name="<?= h($pl['first_name'].' '.$pl['last_name']) ?>"
                 data-pos="<?= h($pl['position_primary']) ?>">
              <div>
                <div class="fw-semibold"><?= h($pl['first_name'].' '.$pl['last_name']) ?></div>
                <div class="text-muted"><?= h($pl['position_primary']) ?></div>
              </div>
              <span class="badge text-bg-<?= $pl['availability']==='available'?'success':($pl['availability']==='injured'?'danger':'warning') ?>">
                <?= h($pl['availability']) ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>

        <hr>
        <div class="vstack gap-2">
          <input class="form-control" id="lineupName" value="Starting XI" />
          <select class="form-select" id="formation">
            <option>4-3-3</option>
            <option>4-2-3-1</option>
            <option>3-5-2</option>
            <option>4-4-2</option>
          </select>
          <button class="btn btn-primary" id="saveLineupBtn">Save lineup</button>
          <div id="toastArea"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xxl-9">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Pitch</h5>

        <div class="pitch" id="pitch">
          <!-- Slots are coded; JS positions them by formation -->
          <?php foreach (['GK','LB','CB1','CB2','RB','DM','CM1','CM2','LW','ST','RW'] as $slot): ?>
            <div class="slot" data-slot="<?= h($slot) ?>">
              <div class="slot-label"><?= h($slot) ?></div>
              <div class="slot-player text-truncate">Drop player</div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="text-muted small mt-2">Drag players from the left list onto pitch slots. Drag from a slot back to the list to remove.</div>
      </div>
    </div>
  </div>
</div>

<script>
window.APP = { baseUrl: "<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>" };
</script>

<script src="/squad-manager/assets/js/lineup.js"></script>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
