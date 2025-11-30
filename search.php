<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
session_start();

$q = $_GET['q'] ?? '';
$results = [];

if ($q) {
  $folders = [
    "uploads/materials",
    "uploads/assignments",
    "uploads/public",
    "uploads/submissions"
  ];

  foreach ($folders as $fd) {
    if (!is_dir($fd)) continue;

    foreach (scandir($fd) as $f) {
      if ($f === "." || $f === "..") continue;

      if (stripos($f, $q) !== false) {
        $results[] = [
          "name" => $f,
          "path" => "$fd/$f"
        ];
      }
    }
  }
}
?>

<div class="card">
  <h2>Search Files</h2>

  <form method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search keywords...">
    <button class="button" type="submit">Search</button>
  </form>

  <?php if ($q): ?>
    <h3>Results</h3>

    <?php if (empty($results)): ?>
      <p>No files found.</p>
    <?php else: ?>
      <ul class="simple">
        <?php foreach ($results as $r): ?>
          <li><a href="<?= htmlspecialchars($r['path']) ?>"><?= htmlspecialchars($r['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

  <?php endif; ?>

</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
