<?php
function get_db() {
  $dbfile = __DIR__ . '/../securecourse.db';
  $init = !file_exists($dbfile);
  $pdo = new PDO('sqlite:' . $dbfile);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  if ($init) {
    $pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, username TEXT UNIQUE, password TEXT, role TEXT);");
    $pdo->exec("CREATE TABLE logs (id INTEGER PRIMARY KEY, event TEXT, user TEXT, path TEXT, ts INTEGER);");
  }
  return $pdo;
}
