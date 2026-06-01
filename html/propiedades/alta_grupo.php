<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();

$data = json_decode(file_get_contents('php://input'), true);

$año = $data['año'] ?? null;
$aula = $data['aula'] ?? null;
$carrera_id = $data['carrera_id'] ?? null;

if (!$año || !$aula || !$carrera_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos: año, aula o carrera_id']);
    exit;
}

// Validar rangos
if ($año < 1 || $año > 4) {
    echo json_encode(['status' => 'error', 'message' => 'El año debe estar entre 1 y 4']);
    exit;
}

if ($aula < 1 || $aula > 10) {
    echo json_encode(['status' => 'error', 'message' => 'El aula debe estar entre 1 y 10']);
    exit;
}

// Verificar que la carrera existe
$check = $db->prepare("SELECT id FROM carrera WHERE id = ?");
$check->bind_param("i", $carrera_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'La carrera seleccionada no existe']);
    exit;
}
$check->close();

$stmt = $db->prepare("INSERT INTO grupo (año, aula, carrera_id) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $año, $aula, $carrera_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Grupo guardado con éxito']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $stmt->error]);
}

$stmt->close();
$db->close();
?>