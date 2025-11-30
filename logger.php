<?php
require_once __DIR__ . '/db.php';
function log_event($event, $user=null, $path=null) {
  $pdo = get_db();
  $stmt = $pdo->prepare('INSERT INTO logs (event,user,path,ts) VALUES (:e,:u,:p,:t)');
  $stmt->execute([':e'=>$event, ':u'=>$user, ':p'=>$path, ':t'=>time()]);
}

function recent_logs($limit=100) {
  $pdo = get_db();
  $stmt = $pdo->prepare('SELECT * FROM logs ORDER BY ts DESC LIMIT :l');
  $stmt->bindValue(':l', (int)$limit, PDO::PARAM_INT);
  $stmt->execute();
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
