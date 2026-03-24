<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

$teamFromQuery = $_GET['team'] ?? 'main';
if (!in_array($teamFromQuery, ['main', 'academy'], true)) {
  $teamFromQuery = 'main';
}

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;

$pl = [
  'team' => $teamFromQuery,
  'first_name' => '',
  'last_name' => '',
  'photo' => '',
  'dob' => '',
  'nationality' => '',
  'preferred_foot' => 'R',
  'position_primary' => 'CM',
  'positions_secondary' => '',
  'overall_rating' => null,
  'potential_rating' => null,
  'availability' => 'available',
  'contract_end' => null,
  'scholarship_end' => null,
  'minutes_season' => 0,
  'notes' => '',
];

if ($isEdit) {
  $stmt = db()->prepare("SELECT * FROM players WHERE id = :id");
  $stmt->execute([':id' => $id]);
  $row = $stmt->fetch();
  if (!$row) {
    http_response_code(404);
    echo 'Player not found';
    exit;
  }
  $pl = array_merge($pl, $row);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $team = $_POST['team'] ?? $pl['team'];
  if (!in_array($team, ['main', 'academy'], true)) {
    $team = 'academy';
  }

  $first_name = trim($_POST['first_name'] ?? '');
  $last_name = trim($_POST['last_name'] ?? '');
  $dob = trim($_POST['dob'] ?? '');
  $nationality = trim($_POST['nationality'] ?? '');
  $preferred_foot = $_POST['preferred_foot'] ?? 'R';
  $position_primary = $_POST['position_primary'] ?? 'CM';
  $positions_secondary = trim($_POST['positions_secondary'] ?? '');
  $availability = $_POST['availability'] ?? 'available';
  $overall_rating = trim($_POST['overall_rating'] ?? '');
  $potential_rating = trim($_POST['potential_rating'] ?? '');
  $minutes_season = (int)($_POST['minutes_season'] ?? 0);
  $contract_end = trim($_POST['contract_end'] ?? '');
  $scholarship_end = trim($_POST['scholarship_end'] ?? '');
  $notes = trim($_POST['notes'] ?? '');
  $photo = $pl['photo'] ?? '';

  if ($first_name === '') $errors[] = 'First name is required.';
  if ($last_name === '') $errors[] = 'Last name is required.';
  if ($dob === '') $errors[] = 'Date of birth is required.';

  if (!in_array($preferred_foot, ['L', 'R', 'B'], true)) {
    $preferred_foot = 'R';
  }

  $validPositions = ['GK','CB','LB','RB','DM','CM','AM','LW','RW','ST'];
  if (!in_array($position_primary, $validPositions, true)) {
    $position_primary = 'CM';
  }

  $validAvailability = ['available','doubtful','injured','suspended'];
  if (!in_array($availability, $validAvailability, true)) {
    $availability = 'available';
  }

  $overall_rating = $overall_rating === '' ? null : (int)$overall_rating;
  $potential_rating = $potential_rating === '' ? null : (int)$potential_rating;

  if ($overall_rating !== null && ($overall_rating < 1 || $overall_rating > 99)) {
    $errors[] = 'Overall rating must be between 1 and 99.';
  }

  if ($potential_rating !== null && ($potential_rating < 1 || $potential_rating > 99)) {
    $errors[] = 'Potential rating must be between 1 and 99.';
  }

  if ($minutes_season < 0) {
    $minutes_season = 0;
  }

  $contract_end = $contract_end === '' ? null : $contract_end;
  $scholarship_end = $scholarship_end === '' ? null : $scholarship_end;

  if (!empty($_FILES['photo']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/players/';
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $tmpName = $_FILES['photo']['tmp_name'];
    $originalName = basename($_FILES['photo']['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed, true)) {
      $errors[] = 'Photo must be JPG, JPEG, PNG, or WEBP.';
    } else {
      if (!empty($pl['photo'])) {
        $oldPath = __DIR__ . '/../' . $pl['photo'];
        if (is_file($oldPath)) {
          @unlink($oldPath);
        }
      }

      $safeName = uniqid('player_', true) . '.' . $ext;
      $targetPath = $uploadDir . $safeName;
      $dbPath = 'uploads/players/' . $safeName;

      if (move_uploaded_file($tmpName, $targetPath)) {
        $photo = $dbPath;
      } else {
        $errors[] = 'Failed to upload photo.';
      }
    }
  }

  if (!$errors) {
    if ($isEdit) {
      $sql = "UPDATE players SET
        team = :team,
        first_name = :first_name,
        last_name = :last_name,
        photo = :photo,
        dob = :dob,
        nationality = :nationality,
        preferred_foot = :preferred_foot,
        position_primary = :position_primary,
        positions_secondary = :positions_secondary,
        overall_rating = :overall_rating,
        potential_rating = :potential_rating,
        availability = :availability,
        contract_end = :contract_end,
        scholarship_end = :scholarship_end,
        minutes_season = :minutes_season,
        notes = :notes
        WHERE id = :id";
      $stmt = db()->prepare($sql);
      $stmt->execute([
        ':team' => $team,
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':photo' => $photo ?: null,
        ':dob' => $dob,
        ':nationality' => $nationality ?: null,
        ':preferred_foot' => $preferred_foot,
        ':position_primary' => $position_primary,
        ':positions_secondary' => $positions_secondary ?: null,
        ':overall_rating' => $overall_rating,
        ':potential_rating' => $potential_rating,
        ':availability' => $availability,
        ':contract_end' => $contract_end,
        ':scholarship_end' => $scholarship_end,
        ':minutes_season' => $minutes_season,
        ':notes' => $notes ?: null,
        ':id' => $id,
      ]);
      header('Location: ' . APP_BASE . '/pages/player.php?id=' . $id);
      exit;
    } else {
      $sql = "INSERT INTO players (
        team, first_name, last_name, photo, dob, nationality, preferred_foot,
        position_primary, positions_secondary, overall_rating, potential_rating,
        availability, contract_end, scholarship_end, minutes_season, notes
      ) VALUES (
        :team, :first_name, :last_name, :photo, :dob, :nationality, :preferred_foot,
        :position_primary, :positions_secondary, :overall_rating, :potential_rating,
        :availability, :contract_end, :scholarship_end, :minutes_season, :notes
      )";
      $stmt = db()->prepare($sql);
      $stmt->execute([
        ':team' => $team,
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':photo' => $photo ?: null,
        ':dob' => $dob,
        ':nationality' => $nationality ?: null,
        ':preferred_foot' => $preferred_foot,
        ':position_primary' => $position_primary,
        ':positions_secondary' => $positions_secondary ?: null,
        ':overall_rating' => $overall_rating,
        ':potential_rating' => $potential_rating,
        ':availability' => $availability,
        ':contract_end' => $contract_end,
        ':scholarship_end' => $scholarship_end,
        ':minutes_season' => $minutes_season,
        ':notes' => $notes ?: null,
      ]);
      $newId = (int)db()->lastInsertId();
      header('Location: ' . APP_BASE . '/pages/player.php?id=' . $newId);
      exit;
    }
  }

  $pl = array_merge($pl, [
    'team' => $team,
    'first_name' => $first_name,
    'last_name' => $last_name,
    'photo' => $photo,
    'dob' => $dob,
    'nationality' => $nationality,
    'preferred_foot' => $preferred_foot,
    'position_primary' => $position_primary,
    'positions_secondary' => $positions_secondary,
    'overall_rating' => $overall_rating,
    'potential_rating' => $potential_rating,
    'availability' => $availability,
    'contract_end' => $contract_end,
    'scholarship_end' => $scholarship_end,
    'minutes_season' => $minutes_season,
    'notes' => $notes,
  ]);
}

$pageTitle = $isEdit ? 'Edit Player' : 'Add Player';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-12 col-xxl-9">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <h4 class="mb-0"><?= h($pageTitle) ?></h4>
          <a class="btn btn-outline-secondary btn-sm" href="<?= APP_BASE ?>/pages/squad.php?team=<?= h($pl['team']) ?>">Back to squad</a>
        </div>

        <?php if ($errors): ?>
          <div class="alert alert-danger mt-3">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= h($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form class="row g-3 mt-1" method="post" enctype="multipart/form-data">
          <div class="col-md-3">
            <label class="form-label">Team</label>
            <select class="form-select" name="team">
              <option value="main" <?= $pl['team'] === 'main' ? 'selected' : '' ?>>Main</option>
              <option value="academy" <?= $pl['team'] === 'academy' ? 'selected' : '' ?>>Academy</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">First name</label>
            <input class="form-control" name="first_name" value="<?= h($pl['first_name']) ?>" required>
          </div>

          <div class="col-md-5">
            <label class="form-label">Last name</label>
            <input class="form-control" name="last_name" value="<?= h($pl['last_name']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Player photo</label>
            <div id="dropZone" class="player-dropzone">
              <input class="d-none" type="file" name="photo" id="photoInput" accept=".jpg,.jpeg,.png,.webp,image/*">
              <div class="dropzone-content text-center">
                <div class="mb-2 fs-5">Drag & drop photo here</div>
                <div class="text-muted small mb-3">or click to choose a file</div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="choosePhotoBtn">Choose photo</button>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label d-block">Preview</label>
            <img
              id="photoPreview"
              src="<?= h(photo_src($pl)) ?>"
              alt="Player photo"
              class="player-preview-img"
              onerror="this.onerror=null;this.src='<?= APP_BASE ?>/assets/img/default-player.png';"
            >
          </div>

          <div class="col-md-4">
            <label class="form-label">Date of birth</label>
            <input class="form-control" type="date" name="dob" value="<?= h($pl['dob']) ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Nationality</label>
            <input class="form-control" name="nationality" value="<?= h($pl['nationality']) ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label">Preferred foot</label>
            <select class="form-select" name="preferred_foot">
              <?php foreach (['R' => 'Right', 'L' => 'Left', 'B' => 'Both'] as $key => $label): ?>
                <option value="<?= h($key) ?>" <?= $pl['preferred_foot'] === $key ? 'selected' : '' ?>><?= h($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Primary position</label>
            <select class="form-select" name="position_primary">
              <?php foreach (['GK','CB','LB','RB','DM','CM','AM','LW','RW','ST'] as $pos): ?>
                <option value="<?= h($pos) ?>" <?= $pl['position_primary'] === $pos ? 'selected' : '' ?>><?= h($pos) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-8">
            <label class="form-label">Secondary positions</label>
            <input class="form-control" name="positions_secondary" value="<?= h($pl['positions_secondary']) ?>" placeholder="e.g. LB, DM">
          </div>

          <div class="col-md-4">
            <label class="form-label">Availability</label>
            <select class="form-select" name="availability">
              <?php foreach (['available','doubtful','injured','suspended'] as $availability): ?>
                <option value="<?= h($availability) ?>" <?= $pl['availability'] === $availability ? 'selected' : '' ?>><?= h(ucfirst($availability)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Overall</label>
            <input class="form-control" type="number" min="1" max="99" name="overall_rating" value="<?= h((string)($pl['overall_rating'] ?? '')) ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label">Potential</label>
            <input class="form-control" type="number" min="1" max="99" name="potential_rating" value="<?= h((string)($pl['potential_rating'] ?? '')) ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label">Minutes (season)</label>
            <input class="form-control" type="number" min="0" name="minutes_season" value="<?= h((string)$pl['minutes_season']) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Contract end (main team)</label>
            <input class="form-control" type="date" name="contract_end" value="<?= h($pl['contract_end'] ?? '') ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Scholarship end (academy)</label>
            <input class="form-control" type="date" name="scholarship_end" value="<?= h($pl['scholarship_end'] ?? '') ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Notes</label>
            <textarea class="form-control" rows="4" name="notes"><?= h($pl['notes']) ?></textarea>
          </div>

          <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create player' ?></button>

            <?php if ($isEdit): ?>
              <button type="button" class="btn btn-outline-danger ms-auto" data-action="deletePlayer" data-player-id="<?= (int)$id ?>">Delete player</button>
            <?php endif; ?>
          </div>

          <div id="toastArea" class="mt-2"></div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
window.APP = { baseUrl: "<?= h(APP_BASE) ?>" };

document.addEventListener("DOMContentLoaded", () => {
  const dropZone = document.getElementById("dropZone");
  const photoInput = document.getElementById("photoInput");
  const choosePhotoBtn = document.getElementById("choosePhotoBtn");
  const photoPreview = document.getElementById("photoPreview");

  if (!dropZone || !photoInput || !choosePhotoBtn || !photoPreview) return;

  choosePhotoBtn.addEventListener("click", () => photoInput.click());

  dropZone.addEventListener("click", (e) => {
    if (e.target !== choosePhotoBtn) {
      photoInput.click();
    }
  });

  photoInput.addEventListener("change", () => {
    if (photoInput.files && photoInput.files[0]) {
      updatePreview(photoInput.files[0]);
    }
  });

  ["dragenter", "dragover"].forEach((eventName) => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropZone.classList.add("dragover");
    });
  });

  ["dragleave", "drop"].forEach((eventName) => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropZone.classList.remove("dragover");
    });
  });

  dropZone.addEventListener("drop", (e) => {
    const files = e.dataTransfer.files;
    if (!files || !files.length) return;

    const file = files[0];
    if (!file.type.startsWith("image/")) {
      alert("Please drop an image file.");
      return;
    }

    photoInput.files = files;
    updatePreview(file);
  });

  function updatePreview(file) {
    if (!file.type.startsWith("image/")) return;

    const reader = new FileReader();
    reader.onload = function (event) {
      photoPreview.src = event.target.result;
    };
    reader.readAsDataURL(file);
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
