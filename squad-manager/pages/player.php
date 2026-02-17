<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM players WHERE id = :id");
$stmt->execute([':id' => $id]);
$pl = $stmt->fetch();
if (!$pl) { http_response_code(404); echo "Player not found"; exit; }

$pageTitle = $pl['first_name'] . " " . $pl['last_name'];
require_once __DIR__ . "/../includes/header.php";
?>

<div class="row g-3">
  <div class="col-12 col-xxl-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-1"><?= h($pageTitle) ?></h4>
        <div class="text-muted mb-2"><?= h(strtoupper($pl['team'])) ?> • <?= calc_age($pl['dob']) ?> • <?= h($pl['nationality'] ?? '-') ?></div>

        <div class="d-flex gap-2 flex-wrap mb-3">
          <span class="badge text-bg-dark"><?= h($pl['position_primary']) ?></span>
          <?php if (!empty($pl['positions_secondary'])): ?>
            <span class="badge text-bg-secondary"><?= h($pl['positions_secondary']) ?></span>
          <?php endif; ?>
          <span class="badge text-bg-info">Foot: <?= h($pl['preferred_foot']) ?></span>
          <span class="badge text-bg-<?= $pl['availability']==='available'?'success':($pl['availability']==='injured'?'danger':'warning') ?>">
            <?= h($pl['availability']) ?>
          </span>
        </div>

        <div class="d-flex gap-2">
          <?php if ($pl['team'] === 'academy'): ?>
            <button class="btn btn-primary" data-action="moveTeam" data-player-id="<?= (int)$pl['id'] ?>" data-team="main">Promote to Main</button>
          <?php else: ?>
            <button class="btn btn-outline-secondary" data-action="moveTeam" data-player-id="<?= (int)$pl['id'] ?>" data-team="academy">Send to Academy</button>
          <?php endif; ?>
          <a class="btn btn-outline-secondary"
          href="/squad-manager/pages/player_form.php?id=<?= (int)$pl['id'] ?>">
            Edit player
          </a>

        </div>
      </div>
    </div>

    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <h6 class="card-title">Notes</h6>
        <div class="text-muted small" style="white-space: pre-wrap;"><?= h($pl['notes'] ?? '—') ?></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xxl-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview">Overview</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#admin">Admin</button></li>
        </ul>

        <div class="tab-content pt-3">
          <div class="tab-pane fade show active" id="overview">
            <div class="row g-3">
              <div class="col-md-4"><div class="p-3 border rounded bg-white">
                <div class="text-muted small">Overall</div>
                <div class="fs-3"><?= h($pl['overall_rating'] ?? '-') ?></div>
              </div></div>
              <div class="col-md-4"><div class="p-3 border rounded bg-white">
                <div class="text-muted small">Potential</div>
                <div class="fs-3"><?= h($pl['potential_rating'] ?? '-') ?></div>
              </div></div>
              <div class="col-md-4"><div class="p-3 border rounded bg-white">
                <div class="text-muted small">Minutes (season)</div>
                <div class="fs-3"><?= (int)$pl['minutes_season'] ?></div>
              </div></div>
            </div>
          </div>

          <div class="tab-pane fade" id="admin">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="p-3 border rounded bg-white">
                  <div class="text-muted small">Contract end</div>
                  <div class="fs-5"><?= h($pl['contract_end'] ?? '—') ?></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="p-3 border rounded bg-white">
                  <div class="text-muted small">Scholarship end</div>
                  <div class="fs-5"><?= h($pl['scholarship_end'] ?? '—') ?></div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <div id="toastArea" class="mt-2"></div>
      </div>
    </div>
  </div>
</div>

<script>
window.APP = { baseUrl: "<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>" };
</script>


<?php require_once __DIR__ . "/../includes/footer.php"; ?>
