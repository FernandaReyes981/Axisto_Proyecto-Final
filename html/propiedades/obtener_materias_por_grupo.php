<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$carrera_id = $_GET['carrera_id'] ?? 0;
$grupo_id = $_GET['grupo_id'] ?? 0;

if ($carrera_id && $grupo_id) {
    $stmt = $db->prepare("SELECT DISTINCT m.id, m.nombre_materia 
                          FROM plan_de_estudios pe 
                          JOIN materia m ON pe.materia_id = m.id 
                          WHERE pe.carreras_id = ? AND pe.grupo_id = ?");
    $stmt->bind_param("ii", $carrera_id, $grupo_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    echo json_encode(['status' => 'success', 'data' => []]);
}
?>