<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$data = json_decode(file_get_contents('php://input'), true);

$maestro_id = $data['maestro_id'] ?? null;
$carrera_id = $data['carrera_id'] ?? null;

if (!$maestro_id || !$carrera_id) {
    echo json_encode(['status' => 'error', 'message' => 'Maestro y carrera son obligatorios']);
    exit;
}

$check = $db->prepare("SELECT usuarios_id FROM maestro WHERE usuarios_id = ?");
$check->bind_param("i", $maestro_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El maestro no existe']);
    exit;
}
$check->close();

$check = $db->prepare("SELECT id FROM carrera WHERE id = ?");
$check->bind_param("i", $carrera_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'La carrera no existe']);
    exit;
}
$check->close();

$stmt = $db->prepare("INSERT INTO maestro_carrera (maestro_id, carrera_id) VALUES (?, ?)");
$stmt->bind_param("ii", $maestro_id, $carrera_id);

try {
    $stmt->execute();
    echo json_encode(['status' => 'success', 'message' => 'Maestro asignado a carrera correctamente']);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'El maestro ya está asignado a esta carrera']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
}
$stmt->close();
$db->close();
?>