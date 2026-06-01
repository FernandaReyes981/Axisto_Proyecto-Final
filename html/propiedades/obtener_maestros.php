<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$result = $db->query("SELECT m.usuarios_id, m.nombre, m.apellido FROM maestro m JOIN usuarios u ON m.usuarios_id = u.id ORDER BY m.nombre");
$data = [];
while ($row = $result->fetch_assoc()) $data[] = $row;
echo json_encode(['status' => 'success', 'data' => $data]);
?>