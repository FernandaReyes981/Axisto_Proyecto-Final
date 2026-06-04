<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require "../../config/database.php";
$db = conectarDB();

$resultado = $db->query("SELECT COUNT(nombre_materia) AS total FROM materia");
$row = $resultado->fetch_assoc();

echo json_encode([
    'status' => 'success', 
    'total_materias' => (int)$row['total']
]);
?>