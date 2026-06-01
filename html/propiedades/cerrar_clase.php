<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$materia_id = $_POST['materia_id'] ?? 0;
$grupo_id = $_POST['grupo_id'] ?? 0;

if (!$materia_id || !$grupo_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos']);
    exit;
}

$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];
$fecha = date('Y-m-d');
$hora_cierre = date('H:i:s');

$query = $db->prepare("SELECT id FROM sesiones_clase WHERE maestro_id = ? AND materia_id = ? AND grupo_id = ? AND fecha = ? AND estado = 'abierta'");
$query->bind_param("iiis", $maestro_id, $materia_id, $grupo_id, $fecha);
$query->execute();
$sesion = $query->get_result()->fetch_assoc();
$query->close();

if (!$sesion) {
    echo json_encode(['status' => 'error', 'message' => 'No hay sesión abierta']);
    exit;
}

// Alumnos del grupo en esta materia
$alumnos_query = "SELECT a.usuarios_id FROM alumno a
                  JOIN alumno_grupo ag ON a.usuarios_id = ag.alumno_id
                  JOIN alumno_materia am ON a.usuarios_id = am.alumno_id
                  WHERE ag.grupo_id = ? AND am.materia_id = ?";
$stmt = $db->prepare($alumnos_query);
$stmt->bind_param("ii", $grupo_id, $materia_id);
$stmt->execute();
$alumnos = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'usuarios_id');
$stmt->close();

$asistieron_query = "SELECT DISTINCT alumno_id FROM asistencias WHERE materia_id = ? AND fecha = ? AND tipo IN ('escaneo','justificante','manual')";
$stmt2 = $db->prepare($asistieron_query);
$stmt2->bind_param("is", $materia_id, $fecha);
$stmt2->execute();
$asistieron = array_column($stmt2->get_result()->fetch_all(MYSQLI_ASSOC), 'alumno_id');
$stmt2->close();

$faltaron = array_diff($alumnos, $asistieron);
$contador = 0;
foreach ($faltaron as $alumno_id) {
    $insert = $db->prepare("INSERT INTO asistencias (alumno_id, materia_id, fecha, hora, tipo) VALUES (?, ?, ?, '00:00:00', 'ausente')");
    $insert->bind_param("iis", $alumno_id, $materia_id, $fecha);
    $insert->execute();
    $contador++;
    $insert->close();
}

$update = $db->prepare("UPDATE sesiones_clase SET estado = 'cerrada', hora_cierre = ? WHERE id = ?");
$update->bind_param("si", $hora_cierre, $sesion['id']);
$update->execute();

echo json_encode(['status' => 'success', 'message' => "Clase cerrada. $contador faltas como 'ausente'."]);
$db->close();
?>