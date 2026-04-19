<?php
// api/login.php
header('Content-Type: application/json; charset=utf-8');

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok'=>0,'error'=>'METHOD_NOT_ALLOWED']); exit;
  }

  // Универсальный парсер тела: JSON или form-urlencoded
  $raw = file_get_contents('php://input');
  $ct  = $_SERVER['CONTENT_TYPE'] ?? '';
  $req = null;

  if (stripos($ct, 'application/json') !== false) {
    $req = json_decode($raw, true);
  }
  if (!is_array($req)) {
    // fallback на form-urlencoded
    $req = $_POST;
    if (!is_array($req) || !$req) {
      // ещё одна попытка распарсить вручную raw (на всякий случай)
      parse_str($raw, $tmp);
      if (is_array($tmp) && $tmp) $req = $tmp;
    }
  }

  $login = isset($req['login']) ? trim((string)$req['login']) : '';
  // поддержим оба имени поля: password / pass
    $pass  = isset($req['password']) ? (string)$req['password'] : ((string)($req['pass'] ?? ''));
    $pass  = trim($pass); // ← убираем случайные пробелы/переводы строки


  if ($login === '' || $pass === '') {
    http_response_code(400);
    echo json_encode(['ok'=>0,'error'=>'LOGIN_OR_PASSWORD_EMPTY']); exit;
  }

  require __DIR__ . '/db.php';

  $stmt = $pdo->prepare('SELECT id, login, pass_hash, role, is_active FROM users WHERE login = ? LIMIT 1');
  $stmt->execute([$login]);
  $u = $stmt->fetch();

  if (!$u) {
    http_response_code(401);
    echo json_encode(['ok'=>0,'error'=>'INVALID_CREDENTIALS','stage'=>'no-user']); exit;
  }
  if (!$u['is_active']) {
    http_response_code(401);
    echo json_encode(['ok'=>0,'error'=>'USER_INACTIVE','stage'=>'inactive']); exit;
  }

  if (!password_verify($pass, $u['pass_hash'])) {
    http_response_code(401);
    echo json_encode(['ok'=>0,'error'=>'INVALID_CREDENTIALS','stage'=>'bad-pass']); exit;
  }

  echo json_encode([
    'ok'   => 1,
    'user' => ['id'=>$u['id'], 'login'=>$u['login'], 'role'=>$u['role']]
  ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>0,'error'=>'SERVER_ERROR','detail'=>$e->getMessage()]);
}
