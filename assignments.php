<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

$dir = __DIR__ . "/uploads/assignments/";
$files = is_dir($dir) ? array_diff(scandir($dir), ['.', '..']) : [];
?>
<div class="card">
  <h2>Assignments</h2>

  <?php if (empty($files)): ?>
    <p>No assignments available.</p>
  <?php else: ?>
    <ul class="simple">
      <?php foreach ($files as $f): ?>
        <li><a href="uploads/assignments/<?= rawurlencode($f) ?>"><?= htmlspecialchars($f) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
