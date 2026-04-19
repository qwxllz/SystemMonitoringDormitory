<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

try {
  if (!isset($_SESSION['uid']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401); echo json_encode(['ok'=>0,'error'=>'UNAUTHORIZED']); exit;
  }

  $raw = file_get_contents('php://input');
  $j = json_decode($raw, true);
  if (!is_array($j)) { http_response_code(400); echo json_encode(['ok'=>0,'error'=>'bad_json']); exit; }

  $login  = trim((string)($j['login'] ?? ''));
  $pass   = (string)($j['password'] ?? '');
  $role   = (string)($j['role'] ?? 'viewer');
  $active = (int)($j['active'] ?? 1);

  if ($login === '' || $pass === '') { http_response_code(400); echo json_encode(['ok'=>0,'error'=>'EMPTY_FIELDS']); exit; }
  if (!preg_match('/^[a-zA-Z0-9_\-.]{3,32}$/', $login)) {
    http_response_code(400); echo json_encode(['ok'=>0,'error'=>'BAD_LOGIN']); exit;
  }
  if (!in_array($role, ['admin','viewer'], true)) $role = 'viewer';
  $active = $active ? 1 : 0;

  require __DIR__ . '/db.php';

  // проверка дубля
  $st = $pdo->prepare('SELECT id FROM users WHERE login = ? LIMIT 1');
  $st->execute([$login]);
  if ($st->fetch()) { http_response_code(409); echo json_encode(['ok'=>0,'error'=>'LOGIN_EXISTS']); exit; }

  $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]);

  $st = $pdo->prepare('INSERT INTO users (login, pass_hash, role, active) VALUES (?,?,?,?)');
  $st->execute([$login, $hash, $role, $active]);
  $id = (int)$pdo->lastInsertId();

  echo json_encode(['ok'=>1,'id'=>$id,'login'=>$login,'role'=>$role,'active'=>$active]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>0,'error'=>'SERVER_ERROR','detail'=>$e->getMessage()]);
}
