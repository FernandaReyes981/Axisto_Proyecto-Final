<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

session_start();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";

try {
    $db = conectarDB();
    if (!$db) {
        throw new Exception('No se pudo conectar a la base de datos');
    }

    $maestro_id = $_SESSION['usuario_id'];
    $carrera_id = isset($_GET['carrera_id']) ? (int)$_GET['carrera_id'] : null;
    $materia_id = isset($_GET['materia_id']) ? (int)$_GET['materia_id'] : null;
    $grupo_id = isset($_GET['grupo_id']) ? (int)$_GET['grupo_id'] : null;
    $fecha_desde = $_GET['fecha_desde'] ?? null;
    $fecha_hasta = $_GET['fecha_hasta'] ?? null;
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 10);
    $offset = ($page - 1) * $limit;

    $sql = "SELECT a.id, a.alumno_id, al.nombre, al.apellido, al.matricula, a.fecha, a.hora, a.tipo
            FROM asistencias a
            JOIN alumno al ON a.alumno_id = al.usuarios_id
            JOIN plan_de_estudios pe ON a.materia_id = pe.materia_id
            WHERE pe.maestro_usuarios_id = ?";
    $params = [$maestro_id];
    $types = "i";

    if ($carrera_id) {
        $sql .= " AND pe.carreras_id = ?";
        $params[] = $carrera_id;
        $types .= "i";
    }
    if ($materia_id) {
        $sql .= " AND a.materia_id = ?";
        $params[] = $materia_id;
        $types .= "i";
    }
    if ($grupo_id) {
        $sql .= " AND al.grupo_id = ?";
        $params[] = $grupo_id;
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

    // Contar total
    $sqlCount = preg_replace('/SELECT.*FROM/', 'SELECT COUNT(*) as total FROM', $sql);
    $stmtCount = $db->prepare($sqlCount);
    $stmtCount->bind_param($types, ...$params);
    $stmtCount->execute();
    $total = $stmtCount->get_result()->fetch_assoc()['total'] ?? 0;
    $stmtCount->close();

    // Obtener datos
    $sql .= " ORDER BY a.fecha DESC, a.hora DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";

    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $asistencias = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $db->close();

    echo json_encode([
        'status' => 'success',
        'asistencias' => $asistencias,
        'total' => $total,
        'page' => $page,
        'limit' => $limit
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>