<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();

$data = json_decode(file_get_contents('php://input'), true);

$nombre_materia = trim($data['nombre_materia'] ?? '');
$carrera_id = isset($data['carrera_id']) ? (int)$data['carrera_id'] : null;
$semestre = isset($data['semestre']) ? (int)$data['semestre'] : null;

if (empty($nombre_materia) || empty($carrera_id) || empty($semestre)) {
    echo json_encode(['status' => 'error', 'message' => 'Nombre, carrera y semestre son obligatorios']);
    exit;
}

if ($semestre < 1 || $semestre > 8) {
    echo json_encode(['status' => 'error', 'message' => 'Semestre debe estar entre 1 y 8']);
    exit;
}

// Verificar que la carrera existe
$checkCarrera = $db->prepare("SELECT id FROM carrera WHERE id = ?");
$checkCarrera->bind_param("i", $carrera_id);
$checkCarrera->execute();
$checkCarrera->store_result();
if ($checkCarrera->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'La carrera no existe']);
    exit;
}
$checkCarrera->close();

// Insertar o obtener materia
$materia_id = null;
$stmt = $db->prepare("SELECT id FROM materia WHERE nombre_materia = ?");
$stmt->bind_param("s", $nombre_materia);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->bind_result($materia_id);
    $stmt->fetch();
    $stmt->close(); // Solo se cierra si no se va a reutilizar
} else {
    $stmt->close(); // Cerrar el select antes de insertar
    $insertMateria = $db->prepare("INSERT INTO materia (nombre_materia) VALUES (?)");
    $insertMateria->bind_param("s", $nombre_materia);
    if (!$insertMateria->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'Error al crear materia: ' . $db->error]);
        exit;
    }
    $materia_id = $insertMateria->insert_id;
    $insertMateria->close();
}

// Insertar en carrera_materia (evitar duplicado)
$insertRel = $db->prepare("INSERT INTO carrera_materia (carrera_id, materia_id, semestre) VALUES (?, ?, ?)");
$insertRel->bind_param("iii", $carrera_id, $materia_id, $semestre);
if ($insertRel->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Materia asociada a la carrera correctamente']);
} else {
    if ($db->errno == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'Esta materia ya está asignada a esta carrera y semestre']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al asociar: ' . $db->error]);
    }
}
$insertRel->close();
$db->close();
?>