<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$data = json_decode(file_get_contents('php://input'), true);

$maestro_id = $data['maestro_id'] ?? null;
$grupo_id = $data['grupo_id'] ?? null;

if (!$maestro_id || !$grupo_id) {
    echo json_encode(['status' => 'error', 'message' => 'Maestro y grupo son obligatorios']);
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

$check = $db->prepare("SELECT id FROM grupo WHERE id = ?");
$check->bind_param("i", $grupo_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El grupo no existe']);
    exit;
}
$check->close();

$stmt = $db->prepare("INSERT INTO maestro_grupo (maestro_id, grupo_id) VALUES (?, ?)");
$stmt->bind_param("ii", $maestro_id, $grupo_id);

try {
    $stmt->execute();
    echo json_encode(['status' => 'success', 'message' => 'Maestro asignado a grupo correctamente']);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'El maestro ya está asignado a este grupo']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
}
$stmt->close();
$db->close();
?>