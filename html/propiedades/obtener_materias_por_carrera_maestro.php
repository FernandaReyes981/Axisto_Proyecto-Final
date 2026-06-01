<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$maestro_id = $_SESSION['usuario_id'];
$carrera_id = $_GET['carrera_id'] ?? 0;
if (!$carrera_id) {
    echo json_encode(['status' => 'error', 'message' => 'Carrera no especificada']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$query = "SELECT DISTINCT m.id, m.nombre_materia, pe.semestre
          FROM plan_de_estudios pe
          JOIN materia m ON pe.materia_id = m.id
          WHERE pe.maestro_usuarios_id = ? AND pe.carreras_id = ?
          ORDER BY pe.semestre, m.nombre_materia";
$stmt = $db->prepare($query);
$stmt->bind_param("ii", $maestro_id, $carrera_id);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $data]);
$db->close();
?>