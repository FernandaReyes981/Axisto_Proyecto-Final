<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$res = $db->query("SELECT id, nombre_carrera FROM carrera");
$carreras = [];
while ($f = $res->fetch_assoc()) $carreras[] = $f;
echo json_encode(['status' => 'success', 'data' => $carreras]);
?>