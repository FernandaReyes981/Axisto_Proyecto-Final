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
$semestre_min = $_GET['semestre_min'] ?? 0;
$semestre_max = $_GET['semestre_max'] ?? 0;

if ($carrera_id && $semestre_min && $semestre_max) {
    $stmt = $db->prepare("SELECT m.id, m.nombre_materia 
                          FROM carrera_materia cm 
                          JOIN materia m ON cm.materia_id = m.id 
                          WHERE cm.carrera_id = ? AND cm.semestre BETWEEN ? AND ?
                          ORDER BY cm.semestre, m.nombre_materia");
    $stmt->bind_param("iii", $carrera_id, $semestre_min, $semestre_max);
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