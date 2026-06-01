<?php
session_start();
header('Content-Type: application/json');
error_reporting(0); // No mostrar errores en pantalla

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No se recibieron datos']);
    exit;
}

$maestro_id = $data['maestro_id'] ?? null;
$grupo_id = $data['grupo_id'] ?? null;
$materias_ids = $data['materias_ids'] ?? [];

if (!$maestro_id || !$grupo_id || empty($materias_ids)) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos: maestro, grupo o materias']);
    exit;
}

// Obtener la carrera del grupo
$queryCarrera = "SELECT carrera_id FROM grupo WHERE id = ?";
$stmt = $db->prepare($queryCarrera);
$stmt->bind_param("i", $grupo_id);
$stmt->execute();
$result = $stmt->get_result();
$grupoRow = $result->fetch_assoc();
$stmt->close();

if (!$grupoRow) {
    echo json_encode(['status' => 'error', 'message' => 'El grupo no existe']);
    exit;
}
$carrera_id = $grupoRow['carrera_id'];

$insertados = 0;
$ya_existian = 0;
$errores = 0;

foreach ($materias_ids as $materia_id) {
    // Verificar si ya existe la asignación
    $check = $db->prepare("SELECT id FROM plan_de_estudios WHERE carreras_id = ? AND materia_id = ? AND grupo_id = ? AND maestro_usuarios_id = ?");
    $check->bind_param("iiii", $carrera_id, $materia_id, $grupo_id, $maestro_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $ya_existian++;
        $check->close();
        continue;
    }
    $check->close();

    // Obtener semestre
    $querySemestre = "SELECT semestre FROM carrera_materia WHERE carrera_id = ? AND materia_id = ?";
    $stmtSem = $db->prepare($querySemestre);
    $stmtSem->bind_param("ii", $carrera_id, $materia_id);
    $stmtSem->execute();
    $resSem = $stmtSem->get_result();
    $semestre = ($resSem->num_rows > 0) ? $resSem->fetch_assoc()['semestre'] : 1;
    $stmtSem->close();

    // Insertar
    $insert = $db->prepare("INSERT INTO plan_de_estudios (carreras_id, materia_id, semestre, grupo_id, maestro_usuarios_id) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("iiiis", $carrera_id, $materia_id, $semestre, $grupo_id, $maestro_id);
    if ($insert->execute()) {
        $insertados++;
    } else {
        $errores++;
    }
    $insert->close();
}

if ($errores > 0) {
    echo json_encode(['status' => 'error', 'message' => "Hubo errores al guardar. Verifique los datos."]);
} elseif ($ya_existian > 0 && $insertados == 0) {
    echo json_encode(['status' => 'warning', 'message' => "Las materias seleccionadas ya estaban asignadas a este maestro en este grupo."]);
} elseif ($ya_existian > 0 && $insertados > 0) {
    echo json_encode(['status' => 'success', 'message' => "Se asignaron $insertados materia(s). $ya_existian ya existían."]);
} else {
    echo json_encode(['status' => 'success', 'message' => "Se asignaron $insertados materia(s) al grupo correctamente"]);
}
$db->close();
?>