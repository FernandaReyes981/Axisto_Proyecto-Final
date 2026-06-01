<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    header('Location: ../../index.php');
    exit;
}
require_once "../../config/database.php";
$db = conectarDB();
$usuario_id = $_SESSION['usuario_id'];

// Obtener datos del alumno
$query = "SELECT a.nombre, a.apellido, a.matricula, a.telefono, a.grupo_id, a.foto, u.correo, g.año, g.aula 
          FROM alumno a 
          JOIN usuarios u ON a.usuarios_id = u.id 
          LEFT JOIN grupo g ON a.grupo_id = g.id 
          WHERE a.usuarios_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$alumno = $result->fetch_assoc();
$stmt->close();

$nombre_completo = $alumno['nombre'] . ' ' . $alumno['apellido'];
$matricula = $alumno['matricula'];
$telefono = $alumno['telefono'] ?? '';
$grupo_id = $alumno['grupo_id'] ?? '';
$grupo_texto = ($alumno['año'] && $alumno['aula']) ? "{$alumno['año']}° - Aula {$alumno['aula']}" : 'Sin grupo';
$correo = $alumno['correo'];
$foto_actual = $alumno['foto'];

// Foto de perfil: prioridad a la foto del usuario, luego default-avatar.png, luego SVG
$foto_src = '';
if (!empty($foto_actual)) {
    $ruta_foto = '../../uploads/perfiles/' . $foto_actual;
    if (file_exists($ruta_foto)) $foto_src = $ruta_foto;
}
if (empty($foto_src) && file_exists('../../img/default-avatar.png')) {
    $foto_src = '../../img/default-avatar.png';
}
if (empty($foto_src)) {
    $foto_src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
}

// Calcular semestre dinámicamente
$semestre = 'No determinado';
if (!empty($grupo_id)) {
    $query_sem = "SELECT MAX(cm.semestre) as max_semestre 
                  FROM alumno_materia am
                  JOIN carrera_materia cm ON am.materia_id = cm.materia_id
                  WHERE am.alumno_id = ? AND cm.carrera_id = (SELECT carrera_id FROM grupo WHERE id = ?)";
    $stmt_sem = $db->prepare($query_sem);
    $stmt_sem->bind_param("ii", $usuario_id, $grupo_id);
    $stmt_sem->execute();
    $res_sem = $stmt_sem->get_result();
    $max_sem = $res_sem->fetch_assoc()['max_semestre'];
    $stmt_sem->close();
    if ($max_sem) {
        $semestre = $max_sem;
    } else {
        $año_grupo = $alumno['año'];
        if ($año_grupo) $semestre = $año_grupo * 2;
    }
}

$mensaje = '';
$error = '';
if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'exito') $mensaje = 'Perfil actualizado correctamente.';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'foto_invalida') $error = 'Formato de foto no válido (solo JPG, PNG) o excede 2MB.';
    else $error = 'Error al actualizar el perfil.';
}

$db->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | PERFIL ALUMNO</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/alumno.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="encabezado__logo" src="../../img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo"><img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo"></button>
</header>
<main class="contenedor">
    <div class="menu-lateral">
        <aside class="menu-lateral__contenido">
            <div class="perfil">
                <img class="perfil__foto" src="<?php echo $foto_src; ?>" alt="foto">
                <div class="perfil__bienvenida">
                    <h3>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h3>
                    <p><?php echo $matricula; ?></p>
                </div>
            </div>
            <nav class="menu-lateral__navegacion">
                <a href="alumno.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg><span>inicio</span></a>
                <a href="alumno-asistencias.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg><span>asistencias</span></a>
                <a href="alumno-justificante.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg><span>justificantes</span></a>
                <a href="alumno-perfil.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg><span>perfil</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad"><img class="facultad__logo" src="../../img/FIC.png" alt="facultad"><div class="facultad__titulo"><h2>Facultad de Informática de Culiacán</h2><h3>Mi perfil</h3></div></div>

        <?php if ($mensaje): ?>
            <div class="alert exito" style="background: #dcfce7; color: #166534; padding: 0.8rem; border-radius: 0.8rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php elseif ($error): ?>
            <div class="alert error" style="background: #fee2e2; color: #991b1b; padding: 0.8rem; border-radius: 0.8rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="formulario validar-cliente perfil-form" method="POST" action="../propiedades/actualizar_perfil_alumno.php" enctype="multipart/form-data">
            <h2 class="formulario__titulo">Información del perfil</h2>

            <!-- Foto de perfil -->
            <div class="campo campo-foto">
                <label class="campo__label">Foto de perfil</label>
                <div class="foto-control">
                    <div class="foto-preview">
                        <img id="preview-foto" src="<?php echo $foto_src; ?>" alt="Vista previa">
                    </div>
                    <div class="foto-actions">
                        <label class="btn-subir-foto">
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg" id="input-foto">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                            <span>Seleccionar foto</span>
                        </label>
                        <?php if (!empty($foto_actual)): ?>
                            <label class="btn-eliminar-foto">
                                <input type="checkbox" name="eliminar_foto" id="eliminar-foto">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                </svg>
                                <span>Eliminar foto</span>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="campo"><label class="campo__label">Nombre completo:</label><input class="campo__input" type="text" value="<?php echo htmlspecialchars($nombre_completo); ?>" disabled></div>
            <div class="campo"><label class="campo__label">Matrícula:</label><input class="campo__input" type="text" value="<?php echo htmlspecialchars($matricula); ?>" disabled></div>
            <div class="campo"><label class="campo__label">Semestre:</label><input class="campo__input" type="text" value="<?php echo htmlspecialchars($semestre); ?>" disabled></div>
            <div class="campo"><label class="campo__label">Grupo:</label><input class="campo__input" type="text" value="<?php echo htmlspecialchars($grupo_texto); ?>" disabled></div>
            <div class="campo"><label class="campo__label">Teléfono:</label><input class="campo__input" type="tel" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>" placeholder="Número de contacto"></div>
            <div class="campo"><label class="campo__label">Correo electrónico:</label><input class="campo__input" type="email" name="correo" value="<?php echo htmlspecialchars($correo); ?>" disabled></div>

            <input type="submit" class="guardar" value="Guardar cambios">
        </form>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
<script src="../../js/validaciones.js"></script>
<script>
    // Script de previsualización y auto-subida (igual que antes, pero adaptado)
    const inputFoto = document.getElementById('input-foto');
    const preview = document.getElementById('preview-foto');
    const eliminarCheckbox = document.getElementById('eliminar-foto');

    function actualizarFoto(data) {
        if (data.status === 'success') {
            if (data.foto_url) {
                preview.src = data.foto_url;
                const fotoMenu = document.querySelector('.perfil__foto');
                if (fotoMenu) fotoMenu.src = data.foto_url;
            } else {
                preview.src = "../../img/default-avatar.png";
                if (!preview.src || preview.src.includes('undefined')) preview.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
                const fotoMenu = document.querySelector('.perfil__foto');
                if (fotoMenu) fotoMenu.src = preview.src;
            }
            const alertDiv = document.querySelector('.alert.exito');
            if (alertDiv) alertDiv.remove();
            const mensaje = document.createElement('div');
            mensaje.className = 'alert exito';
            mensaje.style.cssText = 'background: #dcfce7; color: #166534; padding: 0.8rem; border-radius: 0.8rem; margin-bottom: 1rem;';
            mensaje.textContent = data.message;
            document.querySelector('.contenido-principal').insertBefore(mensaje, document.querySelector('.formulario'));
            setTimeout(() => mensaje.remove(), 3000);
        } else {
            alert(data.message);
        }
    }

    if (inputFoto) {
        inputFoto.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (!(file.type === 'image/jpeg' || file.type === 'image/png' || file.type === 'image/jpg')) {
                alert('Formato no válido. Selecciona JPG o PNG.');
                inputFoto.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('La imagen no puede superar los 2MB.');
                inputFoto.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(event) { preview.src = event.target.result; };
            reader.readAsDataURL(file);
            const formData = new FormData();
            formData.append('foto', file);
            formData.append('auto_subir', '1');
            fetch('../propiedades/actualizar_foto_alumno.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => actualizarFoto(data))
                .catch(err => console.error(err));
        });
    }

    if (eliminarCheckbox) {
        eliminarCheckbox.addEventListener('change', function(e) {
            if (e.target.checked) {
                if (confirm('¿Eliminar foto de perfil?')) {
                    const formData = new FormData();
                    formData.append('eliminar_foto', '1');
                    formData.append('auto_subir', '1');
                    fetch('../propiedades/actualizar_foto_alumno.php', { method: 'POST', body: formData })
                        .then(r => r.json())
                        .then(data => {
                            if (data.status === 'success') {
                                preview.src = "../../img/default-avatar.png";
                                if (!preview.src || preview.src.includes('undefined')) preview.src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
                                const fotoMenu = document.querySelector('.perfil__foto');
                                if (fotoMenu) fotoMenu.src = preview.src;
                                const label = eliminarCheckbox.closest('.btn-eliminar-foto');
                                if (label) label.remove();
                            } else alert(data.message);
                        })
                        .catch(err => console.error(err));
                } else e.target.checked = false;
            }
        });
    }
</script>
</body>
</html>