<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$result = $db->query("SELECT id, nombre_materia FROM materia ORDER BY nombre_materia");
$data = [];
while ($row = $result->fetch_assoc()) $data[] = $row;
echo json_encode(['status' => 'success', 'data' => $data]);
?>