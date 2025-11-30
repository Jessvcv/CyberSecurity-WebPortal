<?php
require_once __DIR__ . '/db.php';

function create_user($username, $password, $role='other') {
  $pdo = get_db();
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare('INSERT INTO users (username,password,role) VALUES (:u,:p,:r)');
  return $stmt->execute([':u'=>$username,':p'=>$hash,':r'=>$role]);
}

function verify_user($username, $password) {
  $pdo = get_db();
  $stmt = $pdo->prepare('SELECT password,role FROM users WHERE username=:u');
  $stmt->execute([':u'=>$username]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$row) return false;
  if (password_verify($password, $row['password'])) return $row['role'];
  return false;
}

function list_users() {
  $pdo = get_db();
  return $pdo->query('SELECT id,username,role FROM users')->fetchAll(PDO::FETCH_ASSOC);
}
