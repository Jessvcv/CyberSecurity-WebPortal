<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
session_start();
require_once __DIR__ . '/includes/user.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'faculty') {
  die("Access denied.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $u = $_POST['username'];
  $p = $_POST['password'];
  $r = $_POST['role'];

  if (create_user($u, $p, $r)) {
    $message = "User created!";
  } else {
    $message = "Error: user exists or could not be created.";
  }
}
?>
<div class="card">
  <h2>Create New User</h2>

  <?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Username</label>
    <input name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role">
      <option value="faculty">Faculty</option>
      <option value="student">Student</option>
      <option value="other">Other</option>
    </select>

    <button class="button" type="submit">Create User</button>
  </form>

</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
