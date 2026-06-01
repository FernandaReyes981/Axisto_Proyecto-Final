<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$eliminar = isset($_POST['eliminar_foto']);
$db = conectarDB();

// Asegurar que la carpeta existe
$upload_dir = '../../uploads/perfiles/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($eliminar) {
    $query = $db->prepare("SELECT foto FROM alumno WHERE usuarios_id = ?");
    $query->bind_param("i", $usuario_id);
    $query->execute();
    $foto_actual = $query->get_result()->fetch_assoc()['foto'];
    if ($foto_actual && file_exists($upload_dir . $foto_actual)) {
        unlink($upload_dir . $foto_actual);
    }
    $update = $db->prepare("UPDATE alumno SET foto = NULL WHERE usuarios_id = ?");
    $update->bind_param("i", $usuario_id);
    $ok = $update->execute();
    $update->close();
    if ($ok) {
        $_SESSION['foto'] = null;
        echo json_encode(['status' => 'success', 'message' => 'Foto eliminada', 'foto_url' => '../../img/default-avatar.png']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al eliminar foto']);
    }
    $db->close();
    exit;
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $archivo = $_FILES['foto'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    if (!in_array($extension, $allowed_ext)) {
        echo json_encode(['status' => 'error', 'message' => 'Formato no válido. Solo JPG, JPEG, PNG.']);
        exit;
    }
    // Validar tipo MIME real usando finfo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $archivo['tmp_name']);
    finfo_close($finfo);
    $allowed_mime = ['image/jpeg', 'image/png'];
    if (!in_array($mime, $allowed_mime)) {
        echo json_encode(['status' => 'error', 'message' => 'El archivo no es una imagen válida (tipo: ' . $mime . ')']);
        exit;
    }
    if ($archivo['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'La imagen no puede superar los 2MB.']);
        exit;
    }
    $foto_nombre = uniqid() . '.' . $extension;
    $destino = $upload_dir . $foto_nombre;
    if (move_uploaded_file($archivo['tmp_name'], $destino)) {
        // Eliminar foto anterior
        $query = $db->prepare("SELECT foto FROM alumno WHERE usuarios_id = ?");
        $query->bind_param("i", $usuario_id);
        $query->execute();
        $foto_actual = $query->get_result()->fetch_assoc()['foto'];
        if ($foto_actual && file_exists($upload_dir . $foto_actual)) {
            unlink($upload_dir . $foto_actual);
        }
        $update = $db->prepare("UPDATE alumno SET foto = ? WHERE usuarios_id = ?");
        $update->bind_param("si", $foto_nombre, $usuario_id);
        if ($update->execute()) {
            $_SESSION['foto'] = $foto_nombre;
            echo json_encode(['status' => 'success', 'message' => 'Foto actualizada', 'foto_url' => '../../uploads/perfiles/' . $foto_nombre]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error al guardar en BD']);
        }
        $update->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al mover el archivo al servidor']);
    }
} else {
    $error_code = $_FILES['foto']['error'] ?? 'sin_archivo';
    echo json_encode(['status' => 'error', 'message' => 'No se recibió el archivo o hubo un error (código: ' . $error_code . ')']);
}
$db->close();
?>