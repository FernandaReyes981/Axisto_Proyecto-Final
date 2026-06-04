<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$result = $db->query("SELECT a.usuarios_id, a.nombre, a.apellido, a.matricula FROM alumno a ORDER BY a.nombre");
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $data]);
?>