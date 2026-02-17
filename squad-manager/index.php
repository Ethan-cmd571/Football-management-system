<?php
$pageTitle = "Dashboard";
require_once __DIR__ . "/includes/header.php";
?>
<div class="row g-3">
  <div class="col-12 col-xl-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Quick links</h5>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary" href="/squad-manager/pages/squad.php?team=main">Main Team Squad</a>
          <a class="btn btn-outline-primary" href="/squad-manager/pages/squad.php?team=academy">Academy Squad</a>
          <a class="btn btn-success" href="/squad-manager/pages/lineup.php?team=main">Lineup Builder</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
