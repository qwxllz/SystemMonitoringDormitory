<?php
// /api/outlet.php
header('Content-Type: application/json; charset=utf-8');
// header('Access-Control-Allow-Origin: https://ВАШ_ДОМЕН'); // при необходимости CORS

$fid = isset($_GET['fid']) ? intval($_GET['fid']) : 0;
if ($fid <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'bad fid']);
    exit;
}

$dsn  = 'mysql:host=127.0.0.1;dbname=building;';
$user = 'root';
$pass = 'Boxing228!';

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $st = $pdo->prepare(
        'SELECT fid, label, type, mac, status, switch_name, switch_port, vlan, installed_at, notes, updated_at
         FROM outlets_attrs
         WHERE fid = :fid'
    );
    $st->execute([':fid' => $fid]);
    $row = $st->fetch();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        exit;
    }

    echo json_encode($row, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'server error']);
}
