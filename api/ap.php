<?php
header('Content-Type: application/json; charset=utf-8');
try {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>0,'error'=>'bad id']); exit; }

  require __DIR__ . '/db.php';

  // тянем AP + имя шкафа
  $sql = "SELECT a.id, a.floor, a.rack_id, a.label, a.model, a.mac, a.ip, a.channel, a.ssid, a.vlan,
                 a.status, a.installed_at, a.notes,
                 r.name AS rack_name
          FROM aps_attrs a
          LEFT JOIN racks_attrs r ON r.id = a.rack_id
          WHERE a.id = ?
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
