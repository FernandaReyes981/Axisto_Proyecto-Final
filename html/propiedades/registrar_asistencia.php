<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";
$db = conectarDB();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'alumno') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$qr_data = $data['qr_data'] ?? null;

if (!$qr_data) {
    echo json_encode(['status' => 'error', 'message' => 'Datos del QR no recibidos']);
    exit;
}

$info = json_decode($qr_data, true);
if (!$info || !isset($info['materia_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'QR inválido (formato incorrecto)']);
    exit;
}

$materia_id = $info['materia_id'];
$maestro_id = $info['maestro_id'];
$token = $info['token'] ?? '';
$tiempo_actual = time();

// Calcular segmentos: actual y anterior (10 segundos cada uno)
$segmento_actual = floor($tiempo_actual / 10);
$segmento_anterior = $segmento_actual - 1;

$token_esperado_actual = md5($maestro_id . $materia_id . $segmento_actual);
$token_esperado_anterior = md5($maestro_id . $materia_id . $segmento_anterior);

$token_valido = ($token === $token_esperado_actual || $token === $token_esperado_anterior);

if (!$token_valido) {
    // Depuración opcional (puedes comentar después)
    error_log("Token inválido. Esperado actual: $token_esperado_actual, anterior: $token_esperado_anterior, recibido: $token");
    echo json_encode(['status' => 'error', 'message' => 'QR inválido o expirado. Vuelve a intentarlo.']);
    exit;
}

$alumno_id = $_SESSION['usuario_id'];
$fecha = date('Y-m-d');
$hora = date('H:i:s');

// Verificar inscripción del alumno en la materia
$checkMateria = $db->prepare("SELECT id FROM alumno_materia WHERE alumno_id = ? AND materia_id = ?");
$checkMateria->bind_param("ii", $alumno_id, $materia_id);
$checkMateria->execute();
$checkMateria->store_result();
if ($checkMateria->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No estás inscrito en esta materia']);
    exit;
}
$checkMateria->close();

// Evitar duplicado de asistencia el mismo día
$checkAsistencia = $db->prepare("SELECT id FROM asistencias WHERE alumno_id = ? AND materia_id = ? AND fecha = ?");
$checkAsistencia->bind_param("iis", $alumno_id, $materia_id, $fecha);
$checkAsistencia->execute();
$checkAsistencia->store_result();
if ($checkAsistencia->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Ya registraste asistencia hoy para esta materia']);
    exit;
}
$checkAsistencia->close();

// Insertar asistencia tipo 'escaneo'
$insert = $db->prepare("INSERT INTO asistencias (alumno_id, materia_id, fecha, hora, tipo) VALUES (?, ?, ?, ?, 'escaneo')");
$insert->bind_param("iiss", $alumno_id, $materia_id, $fecha, $hora);
if ($insert->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Asistencia registrada correctamente']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar: ' . $db->error]);
}
$insert->close();
$db->close();
?>