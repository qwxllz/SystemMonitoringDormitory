<?php
// api/db.php
$DB_dsn  = 'mysql:host=127.0.0.1;port=3306;dbname=building;charset=utf8mb4';
$DB_user = 'root';   // укажи своего пользователя
$DB_pass = 'Boxing228!';     // и пароль

$pdo = new PDO($DB_dsn, $DB_user, $DB_pass, [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
]);
