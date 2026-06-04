<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();
$maestro_id = $_GET['maestro_id'] ?? 0;
$carrera_id = $_GET['carrera_id'] ?? 0;

if ($maestro_id && $carrera_id) {
    $stmt = $db->prepare("SELECT g.id, g.año, g.aula 
                          FROM maestro_grupo mg
                          JOIN grupo g ON mg.grupo_id = g.id
                          WHERE mg.maestro_id = ? AND g.carrera_id = ?");
    $stmt->bind_param("ii", $maestro_id, $carrera_id);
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