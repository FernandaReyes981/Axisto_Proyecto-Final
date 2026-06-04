<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$maestro_id = $_SESSION['usuario_id'];
$carrera_id = $_GET['carrera_id'] ?? 0;
$materia_id = $_GET['materia_id'] ?? 0;
if (!$carrera_id || !$materia_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan parámetros']);
    exit;
}

$db = conectarDB();
$query = "SELECT g.id, g.año, g.aula, m.nombre_materia
          FROM plan_de_estudios pe
          JOIN grupo g ON pe.grupo_id = g.id
          JOIN materia m ON pe.materia_id = m.id
          WHERE pe.maestro_usuarios_id = ? AND pe.carreras_id = ? AND pe.materia_id = ?
          ORDER BY g.año, g.aula";
$stmt = $db->prepare($query);
$stmt->bind_param("iii", $maestro_id, $carrera_id, $materia_id);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
$materia_nombre = '';
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
    if (!$materia_nombre) $materia_nombre = $row['nombre_materia'];
}
$stmt->close();
$db->close();
echo json_encode(['status' => 'success', 'data' => $data, 'materia_nombre' => $materia_nombre]);
?>