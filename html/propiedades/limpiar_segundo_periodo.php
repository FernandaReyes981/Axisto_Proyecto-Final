<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

require_once "../../config/database.php";
$db = conectarDB();

$tablas = ['asistencias', 'justificantes', 'sesiones_clase', 'alumno_materia', 'plan_de_estudios', 'maestro_materia'];
$errores = [];
foreach ($tablas as $tabla) {
    if (!$db->query("TRUNCATE TABLE `$tabla`")) {
        $errores[] = "Error truncando $tabla: " . $db->error;
    }
}

if (empty($errores)) {
    echo json_encode(['status' => 'success', 'message' => 'Segundo período limpiado correctamente (grupos conservados)']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Errores: ' . implode(', ', $errores)]);
}
$db->close();
?>