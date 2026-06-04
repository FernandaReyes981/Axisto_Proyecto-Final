<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$data = json_decode(file_get_contents('php://input'), true);

$alumno_id = $data['alumno_id'] ?? null;
$grupo_id = $data['grupo_id'] ?? null;

if (!$alumno_id || !$grupo_id) {
    echo json_encode(['status' => 'error', 'message' => 'Alumno y grupo son obligatorios']);
    exit;
}

// Verificar que existan
$check = $db->prepare("SELECT usuarios_id FROM alumno WHERE usuarios_id = ?");
$check->bind_param("i", $alumno_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El alumno no existe']);
    exit;
}
$check->close();

$check = $db->prepare("SELECT id FROM grupo WHERE id = ?");
$check->bind_param("i", $grupo_id);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'El grupo no existe']);
    exit;
}
$check->close();

// Asignar grupo
$stmt = $db->prepare("INSERT INTO alumno_grupo (alumno_id, grupo_id) VALUES (?, ?)");
$stmt->bind_param("ii", $alumno_id, $grupo_id);

try {
    $stmt->execute();
    // 🔥 Después de asignar el grupo, inscribir automáticamente en las materias de ese grupo
    $inscritas = inscribirMateriasPorGrupo($db, $alumno_id, $grupo_id);
    echo json_encode([
        'status' => 'success',
        'message' => "Alumno asignado a grupo correctamente. Se inscribió en $inscritas materia(s) nuevas."
    ]);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo json_encode(['status' => 'error', 'message' => 'El alumno ya está asignado a este grupo']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
}
$stmt->close();

// Función auxiliar (igual que en alta_alumno.php)
function inscribirMateriasPorGrupo($db, $alumno_id, $grupo_id) {
    $contador = 0;
    $sql = "SELECT DISTINCT materia_id FROM plan_de_estudios WHERE grupo_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $grupo_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $materias = [];
    while ($row = $result->fetch_assoc()) {
        $materias[] = $row['materia_id'];
    }
    $stmt->close();

    foreach ($materias as $materia_id) {
        $check = $db->prepare("SELECT id FROM alumno_materia WHERE alumno_id = ? AND materia_id = ?");
        $check->bind_param("ii", $alumno_id, $materia_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows == 0) {
            $insert = $db->prepare("INSERT INTO alumno_materia (alumno_id, materia_id) VALUES (?, ?)");
            $insert->bind_param("ii", $alumno_id, $materia_id);
            $insert->execute();
            $contador++;
            $insert->close();
        }
        $check->close();
    }
    return $contador;
}
$db->close();
?>