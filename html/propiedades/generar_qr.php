<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$materia_id = $_GET['materia_id'] ?? null;
$grupo_id = $_GET['grupo_id'] ?? null;
$materia_nombre = $_GET['materia_nombre'] ?? '';

if (!$materia_id || !$grupo_id) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos (materia_id o grupo_id)']);
    exit;
}

$maestro_id = $_SESSION['usuario_id'];

require_once "../../config/database.php";
$db = conectarDB();

// Verificar autorización
$check = $db->prepare("SELECT id FROM plan_de_estudios WHERE maestro_usuarios_id = ? AND materia_id = ? AND grupo_id = ?");
$check->bind_param("iii", $maestro_id, $materia_id, $grupo_id);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado para esta materia/grupo']);
    exit;
}
$check->close();

// Token que cambia cada 10 segundos
$segmento = floor(time() / 10);
$token = md5($maestro_id . $materia_id . $segmento);
// Número aleatorio para que el QR cambie visualmente
$aleatorio = rand(1000, 9999);
$data = json_encode([
    'tipo' => 'asistencia',
    'maestro_id' => $maestro_id,
    'materia_id' => $materia_id,
    'materia' => $materia_nombre,
    'fecha' => date('Y-m-d H:i:s'),
    'token' => $token,
    'rand' => $aleatorio
]);

// Usar URL absoluta para evitar problemas con rutas relativas
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($data);

// Sesión de clase
$fecha_hoy = date('Y-m-d');
$hora_actual = date('H:i:s');
$query = $db->prepare("SELECT id FROM sesiones_clase WHERE maestro_id = ? AND materia_id = ? AND grupo_id = ? AND fecha = ? AND estado = 'abierta'");
$query->bind_param("iiis", $maestro_id, $materia_id, $grupo_id, $fecha_hoy);
$query->execute();
$existe = $query->get_result()->num_rows;
$query->close();

if (!$existe) {
    $insert = $db->prepare("INSERT INTO sesiones_clase (maestro_id, materia_id, grupo_id, fecha, hora_apertura, estado) VALUES (?, ?, ?, ?, ?, 'abierta')");
    $insert->bind_param("iiiss", $maestro_id, $materia_id, $grupo_id, $fecha_hoy, $hora_actual);
    $insert->execute();
    $insert->close();
}

echo json_encode(['status' => 'success', 'qr_url' => $qr_url, 'token' => $token]);
?>