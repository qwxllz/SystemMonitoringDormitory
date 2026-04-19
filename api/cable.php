<?php
header('Content-Type: application/json; charset=utf-8');
try {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>0,'error'=>'bad id']); exit; }

  require __DIR__ . '/db.php';

  // кабель + метки AP и шкафа
  $sql = "SELECT c.id, c.floor, c.ap_id, c.rack_id, c.label, c.media, c.category, c.length_m,
                 c.status, c.installed_at, c.notes,
                 a.label AS ap_label,
                 r.name  AS rack_name
          FROM cables_attrs c
          LEFT JOIN aps_attrs   a ON a.id = c.ap_id
          LEFT JOIN racks_attrs r ON r.id = c.rack_id
          WHERE c.id = ?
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
