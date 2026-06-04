<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    header('Location: ../../index.php');
    exit;
}

$db = conectarDB();
$alumno_id = $_SESSION['usuario_id'];
$materia_id = $_POST['materia_id'] ?? 0;
$fecha_falta = $_POST['fecha_falta'] ?? '';
$motivo = $_POST['motivo'] ?? '';

if (!$materia_id || !$fecha_falta || !$motivo) {
    header('Location: ../alumnos/alumno-justificante.php?error=faltan_datos');
    exit;
}

// --- VALIDACIÓN: verificar que exista sesión de clase en esa fecha (el maestro abrió escáner) ---
$checkSession = $db->prepare("SELECT id FROM sesiones_clase WHERE materia_id = ? AND fecha = ?");
$checkSession->bind_param("is", $materia_id, $fecha_falta);
$checkSession->execute();
$sessionExists = $checkSession->get_result()->num_rows > 0;
$checkSession->close();

if (!$sessionExists) {
    header('Location: ../alumnos/alumno-justificante.php?error=' . urlencode('No se tomó asistencia ese día'));
    exit;
}

// Validar archivo (opcional)
$archivo_nombre = null;
if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $archivo = $_FILES['archivo'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($extension, $allowed)) {
        header('Location: ../alumnos/alumno-justificante.php?error=' . urlencode('Tipo de archivo no permitido'));
        exit;
    }
    if ($archivo['size'] > 10 * 1024 * 1024) {
        header('Location: ../alumnos/alumno-justificante.php?error=' . urlencode('El archivo no puede superar los 10MB'));
        exit;
    }
    $upload_dir = '../../uploads/justificantes/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $archivo_nombre = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $archivo['name']);
    $destino = $upload_dir . $archivo_nombre;
    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        header('Location: ../alumnos/alumno-justificante.php?error=' . urlencode('Error al subir el archivo'));
        exit;
    }
}

// Insertar justificante
$stmt = $db->prepare("INSERT INTO justificantes (alumno_id, materia_id, fecha_falta, motivo, archivo) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisss", $alumno_id, $materia_id, $fecha_falta, $motivo, $archivo_nombre);
if ($stmt->execute()) {
    header('Location: ../alumnos/alumno-justificante.php?exito=1');
} else {
    header('Location: ../alumnos/alumno-justificante.php?error=bd');
}
$stmt->close();
$db->close();
?>