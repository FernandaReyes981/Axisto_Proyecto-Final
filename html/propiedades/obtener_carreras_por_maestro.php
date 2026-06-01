<?php
session_start();
header('Content-Type: application/json');
require_once "../../config/database.php";

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

// Si no se pasa maestro_id por GET, usar el ID de la sesión
$maestro_id = isset($_GET['maestro_id']) ? (int)$_GET['maestro_id'] : $_SESSION['usuario_id'];

$db = conectarDB();
$query = "SELECT DISTINCT c.id, c.nombre_carrera
          FROM plan_de_estudios pe
          JOIN carrera c ON pe.carreras_id = c.id
          WHERE pe.maestro_usuarios_id = ?
          ORDER BY c.nombre_carrera";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $maestro_id);
$stmt->execute();
$result = $stmt->get_result();
$carreras = [];
while ($row = $result->fetch_assoc()) {
    $carreras[] = $row;
}
echo json_encode(['status' => 'success', 'data' => $carreras]);
$db->close();
?>