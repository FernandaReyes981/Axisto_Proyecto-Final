<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$data = json_decode(file_get_contents('php://input'), true);

$alumno_id = $data['alumno_id'] ?? null;
$materia_id = $data['materia_id'] ?? null;

if (!$alumno_id || !$materia_id) {
    echo json_encode(['status' => 'error', 'message' => 'Alumno y materia son obligatorios']);
    exit;
}

$check = $db->prepare("SELECT usuarios_id FROM alumno WHERE usuarios_id = ?");
$check->bind_param("i", $alumno_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no existe']);
    exit;
}
$check->close();

$check = $db->prepare("SELECT id FROM materia WHERE id = ?");
$check->bind_param("i", $materia_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'La materia no existe']);
    exit;
}
$check->close();

$stmt = $db->prepare("INSERT INTO alumno_materia (alumno_id, materia_id) VALUES (?, ?)");
$stmt->bind_param("ii", $alumno_id, $materia_id);

try {
    $stmt->execute();
    echo json_encode(['status' => 'success', 'message' => 'Alumno inscrito en materia correctamente']);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'El alumno ya está inscrito en esta materia']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
}
$stmt->close();
$db->close();
?>