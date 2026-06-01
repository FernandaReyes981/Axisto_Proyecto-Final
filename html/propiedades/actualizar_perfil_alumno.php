<?php
session_start();
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    header('Location: ../../index.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$telefono = $_POST['telefono'] ?? null;
$eliminar_foto = isset($_POST['eliminar_foto']);
$foto_nombre = null;
$db = conectarDB();

// Procesar foto
if ($eliminar_foto) {
    // Obtener foto actual para eliminar archivo
    $queryFoto = $db->prepare("SELECT foto FROM alumno WHERE usuarios_id = ?");
    $queryFoto->bind_param("i", $usuario_id);
    $queryFoto->execute();
    $foto_actual = $queryFoto->get_result()->fetch_assoc()['foto'];
    if ($foto_actual && file_exists("../../uploads/perfiles/" . $foto_actual)) {
        unlink("../../uploads/perfiles/" . $foto_actual);
    }
    $foto_nombre = null; // se actualizará a NULL
} elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $archivo = $_FILES['foto'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];
    if (in_array($extension, $allowed) && $archivo['size'] <= 2 * 1024 * 1024) {
        $foto_nombre = uniqid() . '.' . $extension;
        $destino = "../../uploads/perfiles/" . $foto_nombre;
        if (move_uploaded_file($archivo['tmp_name'], $destino)) {
            // Eliminar foto anterior si existe
            $queryFoto = $db->prepare("SELECT foto FROM alumno WHERE usuarios_id = ?");
            $queryFoto->bind_param("i", $usuario_id);
            $queryFoto->execute();
            $foto_actual = $queryFoto->get_result()->fetch_assoc()['foto'];
            if ($foto_actual && file_exists("../../uploads/perfiles/" . $foto_actual)) {
                unlink("../../uploads/perfiles/" . $foto_actual);
            }
        } else {
            header('Location: ../alumnos/alumno-perfil.php?error=foto_invalida');
            exit;
        }
    } else {
        header('Location: ../alumnos/alumno-perfil.php?error=foto_invalida');
        exit;
    }
}

// Construir consulta de actualización
if ($eliminar_foto) {
    $update = $db->prepare("UPDATE alumno SET telefono = ?, foto = NULL WHERE usuarios_id = ?");
    $update->bind_param("si", $telefono, $usuario_id);
} elseif ($foto_nombre) {
    $update = $db->prepare("UPDATE alumno SET telefono = ?, foto = ? WHERE usuarios_id = ?");
    $update->bind_param("ssi", $telefono, $foto_nombre, $usuario_id);
} else {
    $update = $db->prepare("UPDATE alumno SET telefono = ? WHERE usuarios_id = ?");
    $update->bind_param("si", $telefono, $usuario_id);
}

if ($update->execute()) {
    // Actualizar sesión con la nueva foto
    if ($foto_nombre) $_SESSION['foto'] = $foto_nombre;
    elseif ($eliminar_foto) $_SESSION['foto'] = null;
    header('Location: ../alumnos/alumno-perfil.php?mensaje=exito');
} else {
    header('Location: ../alumnos/alumno-perfil.php?error=db');
}
$update->close();
$db->close();
exit;
?>