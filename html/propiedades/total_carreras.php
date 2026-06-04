<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Verificar sesión (opcional pero recomendado)
if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require "../../config/database.php";
$db = conectarDB();

$resultado = $db->query("SELECT COUNT(nombre_carrera) AS total FROM carrera");
$row = $resultado->fetch_assoc();

echo json_encode([
    'status' => 'success', 
    'total_carreras' => (int)$row['total']
]);
?>