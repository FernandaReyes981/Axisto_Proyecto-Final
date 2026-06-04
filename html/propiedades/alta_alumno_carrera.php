<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$data = json_decode(file_get_contents('php://input'), true);

$alumno_id = $data['alumno_id'] ?? null;
$carrera_id = $data['carrera_id'] ?? null;
$anio = $data['anio'] ?? date('Y');

if (!$alumno_id || !$carrera_id) {
    echo json_encode(['status' => 'error', 'message' => 'Alumno y carrera son obligatorios']);
    exit;
}

// Verificar alumno
$check = $db->prepare("SELECT usuarios_id FROM alumno WHERE usuarios_id = ?");
$check->bind_param("i", $alumno_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no existe']);
    exit;
}
$check->close();

// Verificar carrera
$check = $db->prepare("SELECT id FROM carrera WHERE id = ?");
$check->bind_param("i", $carrera_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'La carrera no existe']);
    exit;
}
$check->close();

// Insertar
$stmt = $db->prepare("INSERT INTO alumno_carrera (alumno_id, carrera_id, anio_inscripcion) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $alumno_id, $carrera_id, $anio);

try {
    $stmt->execute();
    echo json_encode(['status' => 'success', 'message' => 'Alumno inscrito en carrera correctamente']);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'El alumno ya está inscrito en esta carrera']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
}
$stmt->close();
$db->close();
?>