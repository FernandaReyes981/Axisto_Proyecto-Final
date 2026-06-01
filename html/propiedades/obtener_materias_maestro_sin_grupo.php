<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}
require_once "../../config/database.php";
$maestro_id = $_GET['maestro_id'] ?? 0;
if (!$maestro_id) {
    echo json_encode(['status' => 'error', 'message' => 'Falta maestro']);
    exit;
}
$db = conectarDB();
$sql = "SELECT mm.materia_id, m.nombre_materia
        FROM maestro_materia mm
        JOIN materia m ON mm.materia_id = m.id
        WHERE mm.maestro_id = ?
        ORDER BY m.nombre_materia";
$stmt = $db->prepare($sql);
$stmt->bind_param("i", $maestro_id);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $data]);
$db->close();
?>