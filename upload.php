<?php require_once __DIR__ . '/includes/layout.php'; ?>
<?php
session_start();
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/logger.php';

if (!isset($_SESSION['user'])) header("Location: login.php");

$role = $_SESSION['role'];
$message = "";

$valid_types = ['materials','assignments','public','submissions'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $message = "Upload error or no file.";
  } else {
    $upload_type = $_POST['type'] ?? '';

    if (!in_array($upload_type, $valid_types)) {
      $message = "Invalid upload type.";
    } else {
      if ($role === 'faculty' && in_array($upload_type, ['materials','assignments','public'])) {
        $dest = __DIR__ . "/uploads/$upload_type/";
      } elseif ($role === 'student' && $upload_type === 'submissions') {
        $dest = __DIR__ . "/uploads/submissions/";
      } else {
        $dest = null;
        $message = "You do not have permission for that upload type.";
      }

      if ($dest) {
        if (!is_dir($dest)) mkdir($dest, 0755, true);

        $safe_name = secure_filename($_FILES['file']['name']);
        $username = preg_replace('/[^a-z0-9_-]/i', '', $_SESSION['user']);
        $final = $dest . $username . "_" . time() . "_" . $safe_name;

        if (is_uploaded_file($_FILES['file']['tmp_name']) &&
            move_uploaded_file($_FILES['file']['tmp_name'], $final)) {

          chmod($final, 0644);
          log_event("upload", $_SESSION['user'], $final);
          $message = "Upload successful!";
        } else {
          $message = "Failed to save uploaded file.";
        }
      }
    }
  }
}
?>

<div class="card">
  <h2>Upload File</h2>

  <?php if ($message): ?>
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label>Choose File</label>
    <input type="file" name="file" required>

    <label>Upload Category</label>
    <select name="type" required>
      <?php if ($role === 'faculty'): ?>
        <option value="materials">Materials</option>
        <option value="assignments">Assignments</option>
        <option value="public">Public</option>
      <?php endif; ?>

      <?php if ($role === 'student'): ?>
        <option value="submissions">Submission</option>
      <?php endif; ?>
    </select>

    <button class="button" type="submit">Upload</button>
  </form>

</div>
<?php require_once __DIR__ . '/includes/layout_end.php'; ?>
