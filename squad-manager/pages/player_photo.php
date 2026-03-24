<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare("SELECT * FROM players WHERE id = :id");
$stmt->execute([':id' => $id]);
$pl = $stmt->fetch();

if (!$pl) {
  http_response_code(404);
  echo 'Player not found';
  exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['photo_action'] ?? 'upload';

  if ($action === 'remove') {
    if (!empty($pl['photo'])) {
      $oldPath = __DIR__ . '/../' . $pl['photo'];
      if (is_file($oldPath)) {
        @unlink($oldPath);
      }
    }

    $stmt = db()->prepare("UPDATE players SET photo = NULL WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header('Location: ' . APP_BASE . '/pages/player.php?id=' . $id);
    exit;
  }

  if ($action === 'upload') {
    if (empty($_FILES['photo']['name'])) {
      $errors[] = 'Please choose an image.';
    } else {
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
          $stmt = db()->prepare("UPDATE players SET photo = :photo WHERE id = :id");
          $stmt->execute([
            ':photo' => $dbPath,
            ':id' => $id
          ]);

          header('Location: ' . APP_BASE . '/pages/player.php?id=' . $id);
          exit;
        } else {
          $errors[] = 'Failed to upload photo.';
        }
      }
    }
  }
}

$pageTitle = 'Change Player Photo';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8 col-xl-6">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h4 class="mb-0">Change Photo</h4>
          <a class="btn btn-outline-secondary btn-sm"
             href="<?= APP_BASE ?>/pages/player.php?id=<?= (int)$pl['id'] ?>">
            Back to player
          </a>
        </div>

        <div class="mt-3 d-flex align-items-center gap-3">
          <img
            id="photoPreview"
            src="<?= h(photo_src($pl)) ?>"
            alt="Player photo"
            class="player-preview-img"
            onerror="this.onerror=null;this.src='<?= APP_BASE ?>/assets/img/default-player.png';"
          >
          <div>
            <h5 class="mb-1"><?= h($pl['first_name'] . ' ' . $pl['last_name']) ?></h5>
            <div class="text-muted"><?= h($pl['position_primary']) ?> • <?= h(strtoupper($pl['team'])) ?></div>
          </div>
        </div>

        <?php if ($errors): ?>
          <div class="alert alert-danger mt-3 mb-0">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= h($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-4">
          <input type="hidden" name="photo_action" value="upload">

          <div id="dropZone" class="player-dropzone">
            <input class="d-none" type="file" name="photo" id="photoInput" accept=".jpg,.jpeg,.png,.webp,image/*">
            <div class="dropzone-content text-center">
              <div class="mb-2 fs-5">Drag & drop new photo here</div>
              <div class="text-muted small mb-3">or click to choose a file</div>
              <button type="button" class="btn btn-outline-primary btn-sm" id="choosePhotoBtn">
                Choose photo
              </button>
            </div>
          </div>

          <div class="mt-3 d-flex gap-2 flex-wrap">
            <button class="btn btn-primary">Save new photo</button>
          </div>
        </form>

        <form method="post" class="mt-3">
          <input type="hidden" name="photo_action" value="remove">
          <button class="btn btn-outline-danger"
                  onclick="return confirm('Remove this player photo?');">
            Remove photo
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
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