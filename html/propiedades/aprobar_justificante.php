<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$id = $_POST['id'] ?? 0;
if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'ID no válido']);
    exit;
}

$db = conectarDB();

// Obtener datos del justificante
$query = "SELECT alumno_id, materia_id, fecha_falta FROM justificantes WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$justificante = $result->fetch_assoc();
$stmt->close();

if (!$justificante) {
    echo json_encode(['status' => 'error', 'message' => 'Justificante no encontrado']);
    exit;
}

$alumno_id = $justificante['alumno_id'];
$materia_id = $justificante['materia_id'];
$fecha_falta = $justificante['fecha_falta'];

// Validar que exista sesión de clase en esa fecha (para que solo se pueda justificar si hubo asistencia programada)
$checkSession = $db->prepare("SELECT id FROM sesiones_clase WHERE materia_id = ? AND fecha = ?");
$checkSession->bind_param("is", $materia_id, $fecha_falta);
$checkSession->execute();
$sessionExists = $checkSession->get_result()->num_rows > 0;
$checkSession->close();

if (!$sessionExists) {
    echo json_encode(['status' => 'error', 'message' => 'No se tomó asistencia ese día']);
    exit;
}

// Verificar si ya existe una asistencia para ese alumno/materia/fecha
$checkAsistencia = $db->prepare("SELECT id, tipo FROM asistencias WHERE alumno_id = ? AND materia_id = ? AND fecha = ?");
$checkAsistencia->bind_param("iis", $alumno_id, $materia_id, $fecha_falta);
$checkAsistencia->execute();
$resAsis = $checkAsistencia->get_result();
$existeAsistencia = $resAsis->fetch_assoc();
$checkAsistencia->close();

if ($existeAsistencia) {
    // Si ya existe, actualizamos el tipo a 'justificante'
    $update = $db->prepare("UPDATE asistencias SET tipo = 'justificante' WHERE id = ?");
    $update->bind_param("i", $existeAsistencia['id']);
    $update->execute();
    $update->close();
} else {
    // Insertar nueva asistencia con tipo 'justificante'
    $insert = $db->prepare("INSERT INTO asistencias (alumno_id, materia_id, fecha, hora, tipo) VALUES (?, ?, ?, '00:00:00', 'justificante')");
    $insert->bind_param("iis", $alumno_id, $materia_id, $fecha_falta);
    $insert->execute();
    $insert->close();
}

// Cambiar estado del justificante a 'aprobado'
$updateJust = $db->prepare("UPDATE justificantes SET estado = 'aprobado' WHERE id = ?");
$updateJust->bind_param("i", $id);
$ok = $updateJust->execute();
$updateJust->close();

if ($ok) {
    echo json_encode(['status' => 'success', 'message' => 'Justificante aprobado']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al actualizar el justificante']);
}
$db->close();
?>