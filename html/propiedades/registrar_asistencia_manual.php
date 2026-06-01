<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$alumno_id = $_POST['alumno_id'] ?? 0;
$materia_id = $_POST['materia_id'] ?? 0;
$fecha = $_POST['fecha'] ?? '';

if (!$alumno_id || !$materia_id || !$fecha) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos']);
    exit;
}

$hora = date('H:i:s');
$maestro_id = $_SESSION['usuario_id'];
$db = conectarDB();

// 1. Verificar que el alumno está inscrito en la materia
$check = $db->prepare("SELECT id FROM alumno_materia WHERE alumno_id = ? AND materia_id = ?");
$check->bind_param("ii", $alumno_id, $materia_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no está inscrito en esta materia']);
    $check->close();
    $db->close();
    exit;
}
$check->close();

// 2. Verificar que el maestro tiene asignada esta materia (permiso)
$permiso = $db->prepare("SELECT id FROM plan_de_estudios WHERE materia_id = ? AND maestro_usuarios_id = ?");
$permiso->bind_param("ii", $materia_id, $maestro_id);
$permiso->execute();
$permiso->store_result();
if ($permiso->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No tienes permiso para registrar asistencia en esta materia']);
    $permiso->close();
    $db->close();
    exit;
}
$permiso->close();

// 3. (Opcional) Verificar que el alumno pertenece al grupo del maestro (usando plan_de_estudios y alumno_grupo)
// No es estrictamente necesario si ya se verificó la materia, pero añade seguridad.
$grupo_check = $db->prepare("
    SELECT g.id 
    FROM plan_de_estudios pe
    JOIN grupo g ON pe.grupo_id = g.id
    JOIN alumno_grupo ag ON ag.grupo_id = g.id
    WHERE pe.materia_id = ? AND pe.maestro_usuarios_id = ? AND ag.alumno_id = ?
");
$grupo_check->bind_param("iii", $materia_id, $maestro_id, $alumno_id);
$grupo_check->execute();
$grupo_check->store_result();
if ($grupo_check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no pertenece a ningún grupo donde impartas esta materia']);
    $grupo_check->close();
    $db->close();
    exit;
}
$grupo_check->close();

// 4. Evitar duplicados de asistencia en la misma fecha
$dup = $db->prepare("SELECT id FROM asistencias WHERE alumno_id = ? AND materia_id = ? AND fecha = ?");
$dup->bind_param("iis", $alumno_id, $materia_id, $fecha);
$dup->execute();
$dup->store_result();
if ($dup->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Ya existe una asistencia para este alumno en esa fecha']);
    $dup->close();
    $db->close();
    exit;
}
$dup->close();

// 5. Insertar asistencia manual
$insert = $db->prepare("INSERT INTO asistencias (alumno_id, materia_id, fecha, hora, tipo) VALUES (?, ?, ?, ?, 'manual')");
$insert->bind_param("iiss", $alumno_id, $materia_id, $fecha, $hora);
if ($insert->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Asistencia manual registrada a las ' . $hora]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar']);
}
$insert->close();
$db->close();
?>