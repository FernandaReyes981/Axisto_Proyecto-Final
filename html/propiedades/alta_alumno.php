<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../../config/database.php";

$db = conectarDB();
$response = ['status' => 'error', 'message' => ''];

try {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) throw new Exception('No se recibieron datos');

    $nombre = trim($data['nombre'] ?? '');
    $apellido = trim($data['apellido'] ?? '');
    $email = trim($data['email'] ?? '');
    $matricula = trim($data['matricula'] ?? '');
    $telefono = trim($data['telefono'] ?? '');

    if (empty($nombre) || empty($apellido) || empty($email) || empty($matricula)) {
        throw new Exception('Faltan datos: nombre, apellido, email o matrícula');
    }

    // Verificar email
    $check = $db->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) throw new Exception('El correo ya está registrado');
    $check->close();

    // Verificar matrícula
    $check = $db->prepare("SELECT usuarios_id FROM alumno WHERE matricula = ?");
    $check->bind_param("s", $matricula);
    $check->execute();
    if ($check->get_result()->num_rows > 0) throw new Exception('La matrícula ya existe');
    $check->close();

    // Obtener rol alumno
    $rol = $db->query("SELECT id FROM roles WHERE rol = 'alumno'");
    if ($rol->num_rows == 0) throw new Exception('Rol alumno no existe');
    $rol_id = $rol->fetch_assoc()['id'];

    // Contraseña temporal = primer nombre
    $temp_pass = strtolower(explode(' ', $nombre)[0]);
    $hash = password_hash($temp_pass, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $db->prepare("INSERT INTO usuarios (roles_id, correo, contraseña, primer_ingreso) VALUES (?, ?, ?, 1)");
    $stmt->bind_param("iss", $rol_id, $email, $hash);
    if (!$stmt->execute()) throw new Exception('Error al crear usuario: ' . $stmt->error);
    $usuario_id = $stmt->insert_id;
    $stmt->close();

    // Obtener un grupo por defecto (el primero que exista)
    $grupo_res = $db->query("SELECT id FROM grupo LIMIT 1");
    if ($grupo_res->num_rows == 0) throw new Exception('No hay grupos. Crea al menos un grupo en Altas Generales');
    $grupo_id = $grupo_res->fetch_assoc()['id'];

    // Insertar alumno
    $semestre = 1;
    $stmt = $db->prepare("INSERT INTO alumno (usuarios_id, nombre, apellido, telefono, matricula, semestre, grupo_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssii", $usuario_id, $nombre, $apellido, $telefono, $matricula, $semestre, $grupo_id);
    if (!$stmt->execute()) throw new Exception('Error al guardar alumno: ' . $stmt->error);
    $stmt->close();

    // 🔥 NUEVO: Inscribir al alumno en las materias del grupo asignado
    $materias_inscritas = inscribirMateriasPorGrupo($db, $usuario_id, $grupo_id);

    $response = [
        'status' => 'success',
        'message' => "Alumno dado de alta. Contraseña temporal: $temp_pass. Se inscribió en $materias_inscritas materia(s) del grupo."
    ];
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    if (isset($db)) $db->close();
    echo json_encode($response);
    exit;
}

/**
 * Función para inscribir automáticamente a un alumno en todas las materias de un grupo
 * basado en el plan_de_estudios.
 */
function inscribirMateriasPorGrupo($db, $alumno_id, $grupo_id) {
    $contador = 0;
    // Obtener todas las materias asociadas a ese grupo (sin duplicados)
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
        // Evitar duplicados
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
?>