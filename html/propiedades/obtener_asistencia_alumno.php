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

$materia_id = isset($_GET['materia_id']) ? (int)$_GET['materia_id'] : null;
$fecha_desde = $_GET['fecha_desde'] ?? null;
$fecha_hasta = $_GET['fecha_hasta'] ?? null;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Contar total con filtros
$sqlCount = "SELECT COUNT(*) as total FROM asistencias WHERE alumno_id = ?";
$paramsCount = [$alumno_id];
$typesCount = "i";

if ($materia_id) {
    $sqlCount .= " AND materia_id = ?";
    $paramsCount[] = $materia_id;
    $typesCount .= "i";
}
if ($fecha_desde) {
    $sqlCount .= " AND fecha >= ?";
    $paramsCount[] = $fecha_desde;
    $typesCount .= "s";
}
if ($fecha_hasta) {
    $sqlCount .= " AND fecha <= ?";
    $paramsCount[] = $fecha_hasta;
    $typesCount .= "s";
}

$stmtCount = $db->prepare($sqlCount);
$stmtCount->bind_param($typesCount, ...$paramsCount);
$stmtCount->execute();
$total = $stmtCount->get_result()->fetch_assoc()['total'];
$stmtCount->close();

// Obtener datos con filtros y paginación
$sql = "SELECT a.id, m.nombre_materia, a.fecha, a.hora 
        FROM asistencias a
        JOIN materia m ON a.materia_id = m.id
        WHERE a.alumno_id = ?";
$params = [$alumno_id];
$types = "i";

if ($materia_id) {
    $sql .= " AND a.materia_id = ?";
    $params[] = $materia_id;
    $types .= "i";
}
if ($fecha_desde) {
    $sql .= " AND a.fecha >= ?";
    $params[] = $fecha_desde;
    $types .= "s";
}
if ($fecha_hasta) {
    $sql .= " AND a.fecha <= ?";
    $params[] = $fecha_hasta;
    $types .= "s";
}
$sql .= " ORDER BY a.fecha DESC, a.hora DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $db->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$asistencias = [];
while ($row = $result->fetch_assoc()) {
    $asistencias[] = $row;
}
$stmt->close();
$db->close();

echo json_encode([
    'status' => 'success',
    'data' => $asistencias,
    'total' => $total,
    'page' => $page,
    'limit' => $limit
]);
?>