<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
if ($_SESSION['role'] !== 'faculty') die("Access denied.");

$dir = __DIR__ . "/uploads/submissions/";
$files = is_dir($dir) ? array_diff(scandir($dir), ['.', '..']) : [];
?>
<div class="card">
  <h2>Student Submissions</h2>

  <?php if (empty($files)): ?>
    <p>No submissions yet.</p>
  <?php else: ?>
    <ul class="simple">
      <?php foreach ($files as $f): ?>
        <li>
          <a href="uploads/submissions/<?= rawurlencode($f) ?>">
            <?= htmlspecialchars($f) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
