<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$db = conectarDB();
$alumno_id = $_SESSION['usuario_id'];

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Total de justificantes
$countQuery = "SELECT COUNT(*) as total FROM justificantes WHERE alumno_id = ?";
$stmtCount = $db->prepare($countQuery);
$stmtCount->bind_param("i", $alumno_id);
$stmtCount->execute();
$totalResult = $stmtCount->get_result();
$total = $totalResult->fetch_assoc()['total'];
$stmtCount->close();

// Datos paginados
$query = "SELECT j.*, m.nombre_materia 
          FROM justificantes j 
          JOIN materia m ON j.materia_id = m.id 
          WHERE j.alumno_id = ? 
          ORDER BY j.fecha_envio DESC 
          LIMIT ? OFFSET ?";
$stmt = $db->prepare($query);
$stmt->bind_param("iii", $alumno_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
$justificantes = [];
while ($row = $result->fetch_assoc()) {
    $justificantes[] = $row;
}
$stmt->close();
$db->close();

echo json_encode([
    'status' => 'success',
    'data' => $justificantes,
    'total' => $total,
    'page' => $page,
    'limit' => $limit
]);
?>