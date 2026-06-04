<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$maestro_id = $_SESSION['usuario_id'];
$db = conectarDB();

$carrera_id = isset($_GET['carrera_id']) ? (int)$_GET['carrera_id'] : null;
$grupo_id = isset($_GET['grupo_id']) ? (int)$_GET['grupo_id'] : null;
$materia_id_filtro = isset($_GET['materia_id']) ? (int)$_GET['materia_id'] : null;
$fecha_desde = $_GET['fecha_desde'] ?? null;
$fecha_hasta = $_GET['fecha_hasta'] ?? null;

// Obtener materias del maestro con filtros
$sqlMaterias = "SELECT DISTINCT m.id, m.nombre_materia
                FROM plan_de_estudios pe
                JOIN materia m ON pe.materia_id = m.id
                WHERE pe.maestro_usuarios_id = ?";
$params = [$maestro_id];
$types = "i";
if ($carrera_id) {
    $sqlMaterias .= " AND pe.carreras_id = ?";
    $params[] = $carrera_id;
    $types .= "i";
}
if ($grupo_id) {
    $sqlMaterias .= " AND pe.grupo_id = ?";
    $params[] = $grupo_id;
    $types .= "i";
}
if ($materia_id_filtro) {
    $sqlMaterias .= " AND m.id = ?";
    $params[] = $materia_id_filtro;
    $types .= "i";
}
$sqlMaterias .= " ORDER BY m.nombre_materia";
$stmt = $db->prepare($sqlMaterias);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$resMaterias = $stmt->get_result();

$materias = [];
$porcentajes = [];
$total_alumnos_gral = 0;
$total_dias_gral = 0;
$total_asistencias_gral = 0;

while ($row = $resMaterias->fetch_assoc()) {
    $materia_id = $row['id'];
    $materias[] = $row['nombre_materia'];

    // --- 1. Contar alumnos únicos en esta materia y grupo ---
    $sqlAlumnos = "SELECT COUNT(DISTINCT am.alumno_id) as total
                   FROM alumno_materia am
                   JOIN alumno a ON am.alumno_id = a.usuarios_id
                   WHERE am.materia_id = ?";
    $paramsAl = [$materia_id];
    $typesAl = "i";
    if ($grupo_id) {
        $sqlAlumnos .= " AND a.grupo_id = ?";
        $paramsAl[] = $grupo_id;
        $typesAl .= "i";
    }
    $stmtAl = $db->prepare($sqlAlumnos);
    $stmtAl->bind_param($typesAl, ...$paramsAl);
    $stmtAl->execute();
    $totalAlumnos = $stmtAl->get_result()->fetch_assoc()['total'];
    $stmtAl->close();

    if ($totalAlumnos == 0) {
        $porcentajes[] = 0;
        continue;
    }
    $total_alumnos_gral += $totalAlumnos;

    // --- 2. Días de clase en el rango (sesiones abiertas) ---
    $sqlDias = "SELECT COUNT(DISTINCT fecha) as total_dias
                FROM sesiones_clase
                WHERE maestro_id = ? AND materia_id = ?";
    $paramsDias = [$maestro_id, $materia_id];
    $typesDias = "ii";
    if ($grupo_id) {
        $sqlDias .= " AND grupo_id = ?";
        $paramsDias[] = $grupo_id;
        $typesDias .= "i";
    }
    if ($fecha_desde) {
        $sqlDias .= " AND fecha >= ?";
        $paramsDias[] = $fecha_desde;
        $typesDias .= "s";
    }
    if ($fecha_hasta) {
        $sqlDias .= " AND fecha <= ?";
        $paramsDias[] = $fecha_hasta;
        $typesDias .= "s";
    }
    $stmtDias = $db->prepare($sqlDias);
    $stmtDias->bind_param($typesDias, ...$paramsDias);
    $stmtDias->execute();
    $totalDias = $stmtDias->get_result()->fetch_assoc()['total_dias'];
    $stmtDias->close();

    if ($totalDias == 0) {
        $porcentajes[] = 0;
        continue;
    }
    $total_dias_gral += $totalDias;

    // --- 3. Asistencias válidas (no ausentes) en el rango ---
    $sqlAsis = "SELECT COUNT(DISTINCT CONCAT(alumno_id, fecha)) as total_asistencias
                FROM asistencias
                WHERE materia_id = ? AND tipo != 'ausente'";
    $paramsAsis = [$materia_id];
    $typesAsis = "i";
    if ($grupo_id) {
        $sqlAsis .= " AND alumno_id IN (SELECT usuarios_id FROM alumno WHERE grupo_id = ?)";
        $paramsAsis[] = $grupo_id;
        $typesAsis .= "i";
    }
    if ($fecha_desde) {
        $sqlAsis .= " AND fecha >= ?";
        $paramsAsis[] = $fecha_desde;
        $typesAsis .= "s";
    }
    if ($fecha_hasta) {
        $sqlAsis .= " AND fecha <= ?";
        $paramsAsis[] = $fecha_hasta;
        $typesAsis .= "s";
    }
    $stmtAsis = $db->prepare($sqlAsis);
    $stmtAsis->bind_param($typesAsis, ...$paramsAsis);
    $stmtAsis->execute();
    $totalAsistencias = $stmtAsis->get_result()->fetch_assoc()['total_asistencias'];
    $stmtAsis->close();
    $total_asistencias_gral += $totalAsistencias;

    $maxPosibles = $totalAlumnos * $totalDias;
    $porcentaje = ($maxPosibles > 0) ? round(($totalAsistencias / $maxPosibles) * 100, 2) : 0;
    $porcentajes[] = min($porcentaje, 100);
}

$promedio_general = 0;
if ($total_alumnos_gral > 0 && $total_dias_gral > 0) {
    $promedio_general = round(($total_asistencias_gral / ($total_alumnos_gral * $total_dias_gral)) * 100, 2);
    $promedio_general = min($promedio_general, 100);
}

echo json_encode([
    'status' => 'success',
    'materias' => $materias,
    'porcentajes' => $porcentajes,
    'stats' => [
        'total_alumnos' => $total_alumnos_gral,
        'total_dias' => $total_dias_gral,
        'total_asistencias' => $total_asistencias_gral,
        'promedio_general' => $promedio_general
    ]
]);
$db->close();
?>