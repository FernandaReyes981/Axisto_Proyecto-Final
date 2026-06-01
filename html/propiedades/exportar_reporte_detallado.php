<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'maestro') {
    die('No autorizado');
}

require_once "../../config/database.php";
$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];

// Obtener filtros
$carrera_id = isset($_GET['carrera_id']) ? (int)$_GET['carrera_id'] : null;
$materia_id = isset($_GET['materia_id']) ? (int)$_GET['materia_id'] : null;
$grupo_id = isset($_GET['grupo_id']) ? (int)$_GET['grupo_id'] : null;
$fecha_desde = $_GET['fecha_desde'] ?? null;
$fecha_hasta = $_GET['fecha_hasta'] ?? null;
$formato = $_GET['formato'] ?? 'csv';

// 1. Obtener materias del maestro con los filtros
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
if ($materia_id) {
    $sqlMaterias .= " AND m.id = ?";
    $params[] = $materia_id;
    $types .= "i";
}
$sqlMaterias .= " ORDER BY m.nombre_materia";
$stmt = $db->prepare($sqlMaterias);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$resMaterias = $stmt->get_result();
$materias = [];
while ($row = $resMaterias->fetch_assoc()) {
    $materias[$row['id']] = $row['nombre_materia'];
}

if (empty($materias)) {
    die('No hay materias para los filtros seleccionados.');
}

// 2. Obtener alumnos
$idsMaterias = array_keys($materias);
$sqlAlumnos = "SELECT DISTINCT a.usuarios_id, a.nombre, a.apellido, a.matricula, g.año, g.aula
               FROM alumno a
               JOIN alumno_materia am ON a.usuarios_id = am.alumno_id
               LEFT JOIN alumno_grupo ag ON a.usuarios_id = ag.alumno_id
               LEFT JOIN grupo g ON ag.grupo_id = g.id
               WHERE am.materia_id IN (" . implode(',', array_fill(0, count($idsMaterias), '?')) . ")";
$paramsAl = $idsMaterias;
$typesAl = str_repeat('i', count($idsMaterias));
if ($grupo_id) {
    $sqlAlumnos .= " AND ag.grupo_id = ?";
    $paramsAl[] = $grupo_id;
    $typesAl .= "i";
}
$sqlAlumnos .= " ORDER BY a.apellido, a.nombre";
$stmtAl = $db->prepare($sqlAlumnos);
$stmtAl->bind_param($typesAl, ...$paramsAl);
$stmtAl->execute();
$resAl = $stmtAl->get_result();
$alumnos = [];
while ($rowAl = $resAl->fetch_assoc()) {
    $alumnos[$rowAl['usuarios_id']] = $rowAl;
}

if (empty($alumnos)) {
    die('No hay alumnos para los filtros seleccionados.');
}

// 3. Obtener fechas de asistencias (no ausentes) por materia
$fechasPorMateria = [];
foreach ($materias as $mid => $nombre) {
    $sqlFechas = "SELECT DISTINCT fecha
                  FROM asistencias
                  WHERE materia_id = ? AND tipo != 'ausente'";
    $paramsF = [$mid];
    $typesF = "i";
    if ($fecha_desde) {
        $sqlFechas .= " AND fecha >= ?";
        $paramsF[] = $fecha_desde;
        $typesF .= "s";
    }
    if ($fecha_hasta) {
        $sqlFechas .= " AND fecha <= ?";
        $paramsF[] = $fecha_hasta;
        $typesF .= "s";
    }
    $sqlFechas .= " ORDER BY fecha";
    $stmtF = $db->prepare($sqlFechas);
    $stmtF->bind_param($typesF, ...$paramsF);
    $stmtF->execute();
    $resF = $stmtF->get_result();
    $fechas = [];
    while ($rowF = $resF->fetch_assoc()) {
        $fechas[] = $rowF['fecha'];
    }
    $fechasPorMateria[$mid] = $fechas;
}

// 4. Obtener todas las asistencias (no ausentes)
$sqlAsis = "SELECT alumno_id, materia_id, fecha, hora, tipo
            FROM asistencias
            WHERE materia_id IN (" . implode(',', array_fill(0, count($idsMaterias), '?')) . ")
              AND tipo != 'ausente'";
$paramsAsis = $idsMaterias;
$typesAsis = str_repeat('i', count($idsMaterias));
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
$resAsis = $stmtAsis->get_result();
$asistencias = [];
while ($rowAsis = $resAsis->fetch_assoc()) {
    $key = $rowAsis['alumno_id'] . '|' . $rowAsis['materia_id'] . '|' . $rowAsis['fecha'];
    $asistencias[$key] = $rowAsis;
}

// 5. Construir reporte
$reporte = [];
$reporte[] = ['Alumno', 'Matrícula', 'Grupo', 'Materia', 'Fecha', 'Estado', 'Hora', 'Tipo'];

foreach ($materias as $mid => $materiaNombre) {
    $fechas = $fechasPorMateria[$mid];
    if (empty($fechas)) continue;
    foreach ($alumnos as $alumno_id => $alumno) {
        $grupoTexto = ($alumno['año'] && $alumno['aula']) ? "{$alumno['año']}° - Aula {$alumno['aula']}" : 'Sin grupo';
        foreach ($fechas as $fecha) {
            $key = $alumno_id . '|' . $mid . '|' . $fecha;
            if (isset($asistencias[$key])) {
                $estado = 'Asistió';
                $hora = $asistencias[$key]['hora'];
                $tipo = $asistencias[$key]['tipo'];
            } else {
                $estado = 'Falta';
                $hora = '';
                $tipo = '';
            }
            $reporte[] = [
                $alumno['nombre'] . ' ' . $alumno['apellido'],
                $alumno['matricula'],
                $grupoTexto,
                $materiaNombre,
                $fecha,
                $estado,
                $hora,
                $tipo
            ];
        }
    }
}

// 6. Exportar
if ($formato === 'xls') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="reporte_asistencias_detallado.xls"');
} else {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="reporte_asistencias_detallado.csv"');
}
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

foreach ($reporte as $row) {
    fputcsv($output, $row, ',', '"', '\\');
}
fclose($output);
$db->close();
exit;
?>