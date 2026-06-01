<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$carrera_id = $_GET['carrera_id'] ?? 0;
if ($carrera_id) {
    $stmt = $db->prepare("SELECT id, año, aula FROM grupo WHERE carrera_id = ? ORDER BY año, aula");
    $stmt->bind_param("i", $carrera_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $db->query("SELECT id, año, aula FROM grupo ORDER BY año, aula");
}
$data = [];
while ($row = $result->fetch_assoc()) $data[] = $row;
echo json_encode(['status' => 'success', 'data' => $data]);
?>