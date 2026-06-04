<?php
header('Content-Type: application/json; charset=utf-8');

try {
    require "../../config/database.php";
    $db = conectarDB();

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    $nombre_carrera = isset($data['nombre_carrera']) ? trim($data['nombre_carrera']) : null;

    if (empty($nombre_carrera)) {
        throw new Exception("El nombre de la carrera es obligatorio.");
    }

    $stmt = $db->prepare("INSERT INTO carrera (nombre_carrera) VALUES (?)");
    $stmt->bind_param("s", $nombre_carrera);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Carrera registrada correctamente.']);
    } else {
        throw new Exception("Error al insertar en la base de datos.");
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>