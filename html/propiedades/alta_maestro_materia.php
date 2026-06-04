<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}
require_once "../../config/database.php";
$data = json_decode(file_get_contents('php://input'), true);
$maestro_id = $data['maestro_id'] ?? null;
$materia_id = $data['materia_id'] ?? null;
if (!$maestro_id || !$materia_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos']);
    exit;
}
$db = conectarDB();
$check = $db->prepare("SELECT id FROM maestro_materia WHERE maestro_id = ? AND materia_id = ?");
$check->bind_param("ii", $maestro_id, $materia_id);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Esta materia ya está asignada a este maestro']);
    exit;
}
$stmt = $db->prepare("INSERT INTO maestro_materia (maestro_id, materia_id) VALUES (?, ?)");
$stmt->bind_param("ii", $maestro_id, $materia_id);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Materia asignada al maestro correctamente']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar']);
}
$db->close();
?>