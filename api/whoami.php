<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if (!isset($_SESSION['uid'])) { http_response_code(401); echo json_encode(['ok'=>0]); exit; }
echo json_encode(['ok'=>1,'user'=>['id'=>$_SESSION['uid'],'login'=>$_SESSION['login'],'role'=>$_SESSION['role']]]);
