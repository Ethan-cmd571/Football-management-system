<?php echo "<!-- FOOTER LOADED -->"; ?>

<?php
require_once __DIR__ . '/config.php';
$base = defined('APP_BASE') ? APP_BASE : '/squad-manager';
?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Cache-bust app.js so changes always load -->
<script src="<?= $base ?>/assets/js/app.js?v=<?= time() ?>"></script>

</body>
</html>
