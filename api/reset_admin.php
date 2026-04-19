<?php
require __DIR__.'/db.php';
header('Content-Type: text/plain; charset=utf-8');

$login = 'admin';
$new   = 'admin';

$st = $pdo->prepare('SELECT id FROM users WHERE login=?');
$st->execute([$login]);
if (!$st->fetchColumn()) { echo "NO USER\n"; exit; }

$hash = password_hash($new, PASSWORD_DEFAULT);
$up   = $pdo->prepare('UPDATE users SET pass_hash=?, is_active=1 WHERE login=?');
$up->execute([$hash, $login]);
echo "OK\n";
