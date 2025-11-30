<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$role = $_SESSION['role'] ?? 'other';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SecureCourse</title>
  <link rel="stylesheet" href="static/style.css">
</head>

<body class="app">

<div class="app-container">

  <aside class="sidebar">
    <h2>SecureCourse</h2>

    <div class="side-user">
      <div class="avatar"><?= strtoupper(substr(htmlspecialchars($user ?? 'G'),0,1)) ?></div>
      <div class="side-user-text">
        <div class="side-user-name"><?= htmlspecialchars($user ?? 'Guest') ?></div>
        <div class="side-user-role"><?= htmlspecialchars($role) ?></div>
      </div>
    </div>

    <nav class="side-nav">
      <a href="index.php">Dashboard</a>
      <a href="materials.php">Materials</a>
      <a href="assignments.php">Assignments</a>

      <?php if ($role === 'faculty'): ?>
        <a href="upload.php">Upload Files</a>
        <a href="submissions.php">Submissions</a>
      <?php endif; ?>

      <a href="public.php">Public Files</a>
      <a href="search.php">Search</a>

      <?php if ($user): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <button id="themeToggle" class="button small">Toggle Theme</button>
    </div>

  </aside>

  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <h1 class="site-title">Course Portal</h1>
      </div>

      <div class="topbar-right">
        <?php if ($user): ?>
          <div class="profile">
            <span class="profile-name"><?= htmlspecialchars($user) ?></span>
            <span class="profile-role">(<?= htmlspecialchars($role) ?>)</span>
          </div>
        <?php endif; ?>
      </div>
    </header>

    <section class="page-area">
