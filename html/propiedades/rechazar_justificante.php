<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$id = $_POST['id'] ?? 0;
if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'ID no válido']);
    exit;
}

$db = conectarDB();
$stmt = $db->prepare("UPDATE justificantes SET estado = 'rechazado' WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Justificante rechazado']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al rechazar']);
}
$stmt->close();
$db->close();
?>