<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$alumno_id = $_SESSION['usuario_id'];

require_once "../../config/database.php";
$db = conectarDB();

$query = "SELECT m.id, m.nombre_materia, 
                 ma.nombre as maestro_nombre, ma.apellido as maestro_apellido,
                 g.año as grupo_anio, g.aula as grupo_aula,
                 (SELECT COUNT(*) FROM asistencias a WHERE a.materia_id = m.id AND a.alumno_id = ?) as asistencias_totales,
                 (SELECT COUNT(DISTINCT fecha) FROM asistencias a WHERE a.materia_id = m.id) as dias_clase
          FROM alumno_materia am
          JOIN materia m ON am.materia_id = m.id
          JOIN plan_de_estudios pe ON pe.materia_id = m.id
          JOIN maestro ma ON pe.maestro_usuarios_id = ma.usuarios_id
          JOIN grupo g ON pe.grupo_id = g.id
          WHERE am.alumno_id = ?
          ORDER BY m.nombre_materia";

$stmt = $db->prepare($query);
$stmt->bind_param("ii", $alumno_id, $alumno_id);
$stmt->execute();
$result = $stmt->get_result();

$materias = [];
while ($row = $result->fetch_assoc()) {
    $dias_clase = (int)$row['dias_clase'];
    $asistencias = (int)$row['asistencias_totales'];
    $porcentaje = ($dias_clase > 0) ? round(($asistencias / $dias_clase) * 100, 1) : 0;
    $row['porcentaje_asistencia'] = $porcentaje;
    $materias[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $materias]);
$stmt->close();
$db->close();
?>