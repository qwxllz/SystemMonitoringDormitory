<?php
header('Content-Type: application/json; charset=utf-8');
try {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>0,'error'=>'bad id']); exit; }

  require __DIR__ . '/db.php';

  $sql = "SELECT id, floor, name, room_code, notes
          FROM racks_attrs
          WHERE id = ?
          LIMIT 1";
  $st = $pdo->prepare($sql);
  $st->execute([$id]);
  $row = $st->fetch();
  if (!$row) { http_response_code(404); echo json_encode(['ok'=>0,'error'=>'not found']); exit; }

  $row['ok'] = 1;
  echo json_encode($row, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>0,'error'=>'SERVER_ERROR','detail'=>$e->getMessage()]);
}
