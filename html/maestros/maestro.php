<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    header('Location: ../../index.php');
    exit;
}
require_once "../../config/database.php";
$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];

$query = "SELECT DISTINCT c.id, c.nombre_carrera
          FROM plan_de_estudios pe
          JOIN carrera c ON pe.carreras_id = c.id
          WHERE pe.maestro_usuarios_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $maestro_id);
$stmt->execute();
$result = $stmt->get_result();
$carreras = [];
while ($row = $result->fetch_assoc()) {
    $carreras[] = $row;
}
$stmt->close();
$db->close();

$nombre_completo = trim(($_SESSION['nombre'] ?? '') . ' ' . ($_SESSION['apellido'] ?? ''));
if (empty($nombre_completo)) $nombre_completo = $_SESSION['correo'];

$foto_src = '';
if (!empty($_SESSION['foto'])) {
    $ruta_foto = '../../uploads/perfiles/' . $_SESSION['foto'];
    if (file_exists($ruta_foto)) $foto_src = $ruta_foto;
}
if (empty($foto_src) && file_exists('../../img/default-avatar.png')) {
    $foto_src = '../../img/default-avatar.png';
}
if (empty($foto_src)) {
    $foto_src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AXisto | INICIO MAESTRO</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/maestro.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="logo-encabezado" src="../../img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo">
        <img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo">
    </button>
</header>
<main class="contenedor-principal">
    <div class="menu-lateral">
        <aside class="contenido-menu">
            <div class="perfil">
                <img class="foto-usuario" src="<?php echo $foto_src; ?>" alt="foto de perfil">
                <div class="bienvenida">
                    <h2>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h2>
                </div>
            </div>
            <nav class="navegacion-menu">
                <a href="maestro.php" class="nav-link activo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                    <span>inicio</span>
                </a>
                <a href="maestro-asistencias.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg>
                    <span>asistencias</span>
                </a>
                <a href="maestro-justificantes.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg>
                    <span>justificantes</span>
                </a>
                <a href="maestro-perfil.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg>
                    <span>perfil</span>
                </a>
                <a href="maestro-reportes.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12"/><path d="M12 8v3"/><path d="M12 14v.01"/></svg>
                    <span>reportes</span>
                </a>
            </nav>
            <div class="botones">
                <a href="../cerrar_sesion.php" class="cerrar-sesion">salir
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg>
                </a>
            </div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad">
            <div class="logo-facultad"><img src="../../img/FIC.png" alt="facultad"></div>
            <div class="titulo"><h2>Facultad de Informática de Culiacán</h2></div>
        </div>
        <div id="carreras-container">
            <?php foreach ($carreras as $carrera): ?>
                <div class="carrera-item" data-carrera-id="<?php echo $carrera['id']; ?>">
                    <div class="carrera-header">
                        <span><?php echo htmlspecialchars($carrera['nombre_carrera']); ?></span>
                        <span class="icono">▼</span>
                    </div>
                    <div class="materias-lista"></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
<script src="../../js/maestro_materias.js"></script>
</body>
</html>