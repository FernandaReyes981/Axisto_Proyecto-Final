<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";

$materia_id = $_GET['materia_id'] ?? 0;
if (!$materia_id) {
    echo json_encode(['status' => 'error', 'message' => 'Materia no especificada']);
    exit;
}

$db = conectarDB();
$query = "SELECT a.usuarios_id as alumno_id, a.nombre, a.apellido, a.matricula
          FROM alumno_materia am
          JOIN alumno a ON am.alumno_id = a.usuarios_id
          WHERE am.materia_id = ?
          ORDER BY a.apellido, a.nombre";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $materia_id);
$stmt->execute();
$result = $stmt->get_result();
$alumnos = [];
while ($row = $result->fetch_assoc()) {
    $alumnos[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $alumnos]);
$db->close();
?>