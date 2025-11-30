<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$role = $_SESSION['role'] ?? 'other';
?>
<div class="card">
  <h2>Welcome <?= htmlspecialchars($user ?? 'Guest') ?></h2>
  <p>This is your course dashboard. Use the sidebar to navigate.</p>

  <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:12px;">
    <?php if ($role === 'faculty'): ?>
      <a class="button" href="upload.php">Upload Materials</a>
      <a class="button" href="submissions.php">View Submissions</a>
    <?php endif; ?>

    <?php if ($role === 'student'): ?>
      <a class="button" href="assignments.php">View Assignments</a>
      <a class="button" href="upload.php">Submit Assignment</a>
    <?php endif; ?>

    <a class="button" href="materials.php">View Materials</a>
    <a class="button" href="public.php">Public Files</a>
  </div>
</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
