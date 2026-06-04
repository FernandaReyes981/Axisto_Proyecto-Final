<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];

$query = "SELECT DISTINCT m.id, m.nombre_materia, pe.semestre
          FROM plan_de_estudios pe
          JOIN materia m ON pe.materia_id = m.id
          WHERE pe.maestro_usuarios_id = ?
          ORDER BY m.nombre_materia";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $maestro_id);
$stmt->execute();
$result = $stmt->get_result();
$materias = [];
while ($row = $result->fetch_assoc()) {
    $materias[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $materias]);
$db->close();
?>