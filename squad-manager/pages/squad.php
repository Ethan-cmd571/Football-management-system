<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

$team = $_GET['team'] ?? 'main';
if (!in_array($team, ['main', 'academy'], true)) {
  $team = 'main';
}

$q = trim($_GET['q'] ?? '');
$pos = trim($_GET['pos'] ?? '');
$avail = trim($_GET['avail'] ?? '');

$sql = "SELECT * FROM players WHERE team = :team";
$params = [':team' => $team];

if ($q !== '') {
  $sql .= " AND (first_name LIKE :q OR last_name LIKE :q)";
  $params[':q'] = "%{$q}%";
}

if ($pos !== '') {
  $sql .= " AND position_primary = :pos";
  $params[':pos'] = $pos;
}

if ($avail !== '') {
  $sql .= " AND availability = :avail";
  $params[':avail'] = $avail;
}

$sql .= " ORDER BY position_primary, last_name, first_name";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$players = $stmt->fetchAll();

$pageTitle = $team === 'main' ? 'Main Team Squad' : 'Academy Squad';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
  <div class="col-12 col-xxl-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="card-title">Filters</h5>

        <form class="vstack gap-2" method="get">
          <input type="hidden" name="team" value="<?= h($team) ?>">

          <input class="form-control" name="q" value="<?= h($q) ?>" placeholder="Search player...">

          <select class="form-select" name="pos">
            <option value="">All positions</option>
            <?php foreach (['GK','CB','LB','RB','DM','CM','AM','LW','RW','ST'] as $p): ?>
              <option value="<?= h($p) ?>" <?= $pos === $p ? 'selected' : '' ?>><?= h($p) ?></option>
            <?php endforeach; ?>
          </select>

          <select class="form-select" name="avail">
            <option value="">All availability</option>
            <?php foreach (['available','doubtful','injured','suspended'] as $a): ?>
              <option value="<?= h($a) ?>" <?= $avail === $a ? 'selected' : '' ?>><?= h(ucfirst($a)) ?></option>
            <?php endforeach; ?>
          </select>

          <button class="btn btn-primary">Apply</button>
          <a class="btn btn-outline-secondary" href="<?= APP_BASE ?>/pages/squad.php?team=<?= h($team) ?>">Reset</a>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xxl-9">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <h4 class="mb-0"><?= h($pageTitle) ?></h4>
            <a class="btn btn-sm btn-primary" href="<?= APP_BASE ?>/pages/player_form.php?team=<?= h($team) ?>">+ Add player</a>
          </div>
          <span class="text-muted"><?= count($players) ?> players</span>
        </div>

        <div class="table-responsive mt-3">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Pos</th>
                <th>Foot</th>
                <th>Ovr/Pot</th>
                <th>Availability</th>
                <th>Minutes</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($players as $pl): ?>
                <tr>
                  <td>
                    <a class="text-decoration-none d-flex align-items-center gap-2" href="<?= APP_BASE ?>/pages/player.php?id=<?= (int)$pl['id'] ?>">
                      <img src="<?= h(photo_src($pl)) ?>" alt="Player photo" class="player-thumb" onerror="this.onerror=null;this.src='<?= APP_BASE ?>/assets/img/default-player.png';">
                      <span class="fw-medium text-dark"><?= h($pl['first_name'] . ' ' . $pl['last_name']) ?></span>
                    </a>
                  </td>
                  <td><?= calc_age($pl['dob']) ?></td>
                  <td><?= h($pl['position_primary']) ?></td>
                  <td><?= h($pl['preferred_foot']) ?></td>
                  <td><?= h(($pl['overall_rating'] ?? '-') . ' / ' . ($pl['potential_rating'] ?? '-')) ?></td>
                  <td><span class="badge bg-<?= availability_badge_class($pl['availability']) ?>"><?= h($pl['availability']) ?></span></td>
                  <td><?= (int)$pl['minutes_season'] ?></td>
                  <td class="d-flex gap-2 flex-wrap">
  <a class="btn btn-sm btn-outline-primary"
     href="<?= APP_BASE ?>/pages/player_photo.php?id=<?= (int)$pl['id'] ?>">
    Photo
  </a>

  <a class="btn btn-sm btn-outline-secondary"
     href="<?= APP_BASE ?>/pages/player_form.php?id=<?= (int)$pl['id'] ?>">
    Edit
  </a>

  <?php if ($team === 'academy'): ?>
    <button type="button" class="btn btn-sm btn-outline-primary"
      data-action="moveTeam"
      data-player-id="<?= (int)$pl['id'] ?>"
      data-team="main">
      Promote
    </button>
  <?php else: ?>
    <button type="button" class="btn btn-sm btn-outline-secondary"
      data-action="moveTeam"
      data-player-id="<?= (int)$pl['id'] ?>"
      data-team="academy">
      Send to academy
    </button>
  <?php endif; ?>

  <button type="button" class="btn btn-sm btn-outline-danger"
    data-action="deletePlayer"
    data-player-id="<?= (int)$pl['id'] ?>">
    Delete
  </button>
</td>
                </tr>
              <?php endforeach; ?>

              <?php if (!$players): ?>
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">No players found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div id="toastArea" class="mt-2"></div>
      </div>
    </div>
  </div>
</div>

<script>
window.APP = { baseUrl: "<?= h(APP_BASE) ?>" };
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
