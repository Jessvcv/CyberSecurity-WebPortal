<?php
function ensure_logged_in() {
  if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
  }
}

function require_role($role) {
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
    header('HTTP/1.1 403 Forbidden');
    echo 'Access denied';
    exit;
  }
}
