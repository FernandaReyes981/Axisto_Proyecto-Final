<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode([]);
    exit;
}

$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Total de justificantes del maestro
$countQuery = "SELECT COUNT(DISTINCT j.id) as total
               FROM justificantes j
               JOIN plan_de_estudios pe ON pe.materia_id = j.materia_id
               WHERE pe.maestro_usuarios_id = ?";
$stmtCount = $db->prepare($countQuery);
$stmtCount->bind_param("i", $maestro_id);
$stmtCount->execute();
$totalResult = $stmtCount->get_result();
$total = $totalResult->fetch_assoc()['total'];
$stmtCount->close();

$query = "SELECT j.id, j.fecha_falta, j.motivo, j.archivo, j.estado, j.fecha_envio,
                 a.nombre as alumno_nombre, a.apellido as alumno_apellido, a.matricula,
                 m.nombre_materia, g.año, g.aula
          FROM justificantes j
          JOIN alumno a ON j.alumno_id = a.usuarios_id
          JOIN materia m ON j.materia_id = m.id
          JOIN plan_de_estudios pe ON pe.materia_id = m.id AND pe.maestro_usuarios_id = ?
          JOIN grupo g ON pe.grupo_id = g.id
          ORDER BY j.fecha_envio DESC
          LIMIT ? OFFSET ?";

$stmt = $db->prepare($query);
$stmt->bind_param("iii", $maestro_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode([
    'data' => $data,
    'total' => $total,
    'page' => $page,
    'limit' => $limit
]);
$stmt->close();
$db->close();
?>