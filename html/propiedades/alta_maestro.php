<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();

$data = json_decode(file_get_contents('php://input'), true);

$nombre = trim($data['nombre'] ?? '');
$apellido = trim($data['apellido'] ?? '');
$email = trim($data['email'] ?? '');

if (empty($nombre) || empty($apellido) || empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Nombre, apellido y correo son obligatorios']);
    exit;
}

// Verificar si el correo ya existe
$check = $db->prepare("SELECT id FROM usuarios WHERE correo = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'El correo ya está registrado']);
    exit;
}
$check->close();

// Obtener ID del rol 'maestro'
$rolQuery = $db->prepare("SELECT id FROM roles WHERE rol = 'maestro'");
$rolQuery->execute();
$rolResult = $rolQuery->get_result();
if ($rolResult->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No se encontró el rol de maestro']);
    exit;
}
$rolRow = $rolResult->fetch_assoc();
$rolId = $rolRow['id'];
$rolQuery->close();

// Contraseña temporal (nombre+apellido en minúscula sin espacios)
$nombre_simple = explode(' ', trim($nombre))[0];
$passwordTemp = strtolower($nombre_simple);
$hash = password_hash($passwordTemp, PASSWORD_DEFAULT);

// Insertar en usuarios
$insertUser = $db->prepare("INSERT INTO usuarios (roles_id, correo, contraseña) VALUES (?, ?, ?)");
$insertUser->bind_param("iss", $rolId, $email, $hash);
if (!$insertUser->execute()) {
    echo json_encode(['status' => 'error', 'message' => 'Error al crear usuario: ' . $db->error]);
    exit;
}
$usuarioId = $insertUser->insert_id;
$insertUser->close();

// Insertar en maestro (sin número de empleado, sin especialidad, teléfono NULL)
$insertMaestro = $db->prepare("INSERT INTO maestro (usuarios_id, nombre, apellido) VALUES (?, ?, ?)");
$insertMaestro->bind_param("iss", $usuarioId, $nombre, $apellido);
if ($insertMaestro->execute()) {
    echo json_encode(['status' => 'success', 'message' => '✅ Maestro dado de alta. Contraseña temporal: ' . $passwordTemp]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar datos del maestro: ' . $db->error]);
}
$insertMaestro->close();
$db->close();
?>