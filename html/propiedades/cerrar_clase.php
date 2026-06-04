<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

// Verificar que lleguen los datos por POST
$materia_id = isset($_POST['materia_id']) ? (int)$_POST['materia_id'] : 0;
$grupo_id = isset($_POST['grupo_id']) ? (int)$_POST['grupo_id'] : 0;

if (!$materia_id || !$grupo_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos: materia_id o grupo_id']);
    exit;
}

$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];
$fecha = date('Y-m-d');
$hora_cierre = date('H:i:s');

// 1. Verificar que exista una sesión abierta hoy para esta materia y grupo
$query = $db->prepare("SELECT id FROM sesiones_clase WHERE maestro_id = ? AND materia_id = ? AND grupo_id = ? AND fecha = ? AND estado = 'abierta'");
$query->bind_param("iiis", $maestro_id, $materia_id, $grupo_id, $fecha);
$query->execute();
$sesion = $query->get_result()->fetch_assoc();
$query->close();

if (!$sesion) {
    echo json_encode(['status' => 'error', 'message' => 'No hay una sesión abierta para esta materia/grupo hoy']);
    $db->close();
    exit;
}

// 2. Obtener todos los alumnos del grupo que están inscritos en esta materia
$alumnos_query = "SELECT a.usuarios_id 
                  FROM alumno a
                  JOIN alumno_grupo ag ON a.usuarios_id = ag.alumno_id
                  JOIN alumno_materia am ON a.usuarios_id = am.alumno_id
                  WHERE ag.grupo_id = ? AND am.materia_id = ?";
$stmt = $db->prepare($alumnos_query);
$stmt->bind_param("ii", $grupo_id, $materia_id);
$stmt->execute();
$result_alumnos = $stmt->get_result();
$alumnos = [];
while ($row = $result_alumnos->fetch_assoc()) {
    $alumnos[] = $row['usuarios_id'];
}
$stmt->close();

if (empty($alumnos)) {
    echo json_encode(['status' => 'error', 'message' => 'No hay alumnos inscritos en esta materia/grupo']);
    $db->close();
    exit;
}

// 3. Obtener los alumnos que ya tienen asistencia registrada hoy (cualquier tipo excepto ausente)
$asistieron_query = "SELECT DISTINCT alumno_id FROM asistencias WHERE materia_id = ? AND fecha = ? AND tipo != 'ausente'";
$stmt2 = $db->prepare($asistieron_query);
$stmt2->bind_param("is", $materia_id, $fecha);
$stmt2->execute();
$asistieron_res = $stmt2->get_result();
$asistieron = [];
while ($row = $asistieron_res->fetch_assoc()) {
    $asistieron[] = $row['alumno_id'];
}
$stmt2->close();

// 4. Alumnos que faltaron
$faltaron = array_diff($alumnos, $asistieron);

// 5. Insertar faltas como 'ausente'
$insertados = 0;
foreach ($faltaron as $alumno_id) {
    // Verificar si ya existe algún registro para este alumno/materia/fecha (evitar duplicados)
    $check = $db->prepare("SELECT id FROM asistencias WHERE alumno_id = ? AND materia_id = ? AND fecha = ?");
    $check->bind_param("iis", $alumno_id, $materia_id, $fecha);
    $check->execute();
    $check->store_result();
    if ($check->num_rows === 0) {
        $insert = $db->prepare("INSERT INTO asistencias (alumno_id, materia_id, fecha, hora, tipo) VALUES (?, ?, ?, '00:00:00', 'ausente')");
        $insert->bind_param("iis", $alumno_id, $materia_id, $fecha);
        $insert->execute();
        $insertados++;
        $insert->close();
    }
    $check->close();
}

// 6. Cerrar la sesión
$update = $db->prepare("UPDATE sesiones_clase SET estado = 'cerrada', hora_cierre = ? WHERE id = ?");
$update->bind_param("si", $hora_cierre, $sesion['id']);
$update->execute();
$update->close();

$db->close();

echo json_encode(['status' => 'success', 'message' => "Clase cerrada. Se marcaron $insertados faltas como 'ausente'."]);
?>