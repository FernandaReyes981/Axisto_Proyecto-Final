<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$alumno_id = $_GET['alumno_id'] ?? 0;
if (!$alumno_id) {
    echo json_encode(['status' => 'error', 'message' => 'Alumno no especificado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();

// Obtener carrera del alumno y año del grupo
$query = "SELECT ac.carrera_id, g.año 
          FROM alumno a
          JOIN alumno_carrera ac ON a.usuarios_id = ac.alumno_id
          LEFT JOIN alumno_grupo ag ON a.usuarios_id = ag.alumno_id
          LEFT JOIN grupo g ON ag.grupo_id = g.id
          WHERE a.usuarios_id = ?
          LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $alumno_id);
$stmt->execute();
$res = $stmt->get_result();
$alumnoInfo = $res->fetch_assoc();
$stmt->close();

if (!$alumnoInfo) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no tiene carrera o grupo asignado']);
    exit;
}

$carrera_id = $alumnoInfo['carrera_id'];
$año_grupo = $alumnoInfo['año'] ?? 1; // Si no tiene grupo, asumir año 1

// Calcular rango de semestres según año
$semestre_min = ($año_grupo - 1) * 2 + 1;
$semestre_max = $año_grupo * 2;

// Obtener materias de la carrera en ese rango de semestres
$sql = "SELECT m.id, m.nombre_materia, cm.semestre
        FROM carrera_materia cm
        JOIN materia m ON cm.materia_id = m.id
        WHERE cm.carrera_id = ? AND cm.semestre BETWEEN ? AND ?
        ORDER BY cm.semestre, m.nombre_materia";
$stmt = $db->prepare($sql);
$stmt->bind_param("iii", $carrera_id, $semestre_min, $semestre_max);
$stmt->execute();
$result = $stmt->get_result();
$materias = [];
while ($row = $result->fetch_assoc()) {
    $materias[] = $row;
}
$stmt->close();

echo json_encode(['status' => 'success', 'data' => $materias]);
$db->close();
?>