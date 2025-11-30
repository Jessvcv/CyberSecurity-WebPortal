<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
$dir = __DIR__ . "/uploads/public/";
$files = is_dir($dir) ? array_diff(scandir($dir), ['.', '..']) : [];
?>
<div class="card">
  <h2>Public Resources</h2>

  <?php if (empty($files)): ?>
    <p>No public files yet.</p>
  <?php else: ?>
    <ul class="simple">
      <?php foreach ($files as $f): ?>
        <li><a href="uploads/public/<?= rawurlencode($f) ?>"><?= htmlspecialchars($f) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
