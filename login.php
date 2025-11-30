<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
require_once __DIR__ . '/includes/user.php';
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  $role = verify_user($u, $p);

  if ($role !== false) {
    session_regenerate_id(true);
    $_SESSION['user'] = $u;
    $_SESSION['role'] = $role;
    header("Location: index.php");
    exit;
  } else {
    $error = "Invalid username or password.";
  }
}
?>
<div class="card">
  <h2>Login</h2>

  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button class="button" type="submit">Login</button>
  </form>

  <p style="margin-top:12px; color:var(--muted);">
    Demo: prof/profpass · stu1/stupass · guest/guestpass
  </p>
</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
