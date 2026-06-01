<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    header('Location: ../../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | ALUMNOS</title>
    <link rel="shortcut icon" href="/img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/normalize.css">
    <link rel="stylesheet" href="/css/global.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="encabezado__logo" src="/img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo"><img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo"></button>
</header>
<main class="contenedor">
    <div class="menu-lateral">
        <aside class="menu-lateral__contenido">
            <div class="perfil"><svg class="icon icon-tabler" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 21v-2a4 4 0 0 1 4 -4h2"/><path d="M22 16c0 4 -2.5 6 -3.5 6s-3.5 -2 -3.5 -6c1 0 2.5 -.5 3.5 -1.5c1 1 2.5 1.5 3.5 1.5"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/></svg><div class="perfil__bienvenida"><h2>Administrador</h2></div></div>
            <nav class="menu-lateral__navegacion">
                <a href="admin.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg><span>inicio</span></a>
                <a href="admin_maestros.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 19h-3a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v11a1 1 0 0 1 -1 1"/><path d="M12 14a2 2 0 1 0 4.001 -.001a2 2 0 0 0 -4.001 .001"/><path d="M17 19a2 2 0 0 0 -2 -2h-2a2 2 0 0 0 -2 2"/></svg><span>panel maestros</span></a>
                <a href="admin_alumnos.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/><path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4"/></svg><span>panel alumnos</span></a>
                <a href="admin_consultas.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><circle cx="10" cy="14" r="3"/><line x1="12.5" y1="16.5" x2="15" y2="19"/></svg><span>consultar altas</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad"><img class="facultad__logo" src="/img/FIC.png" alt="facultad"><div class="facultad__titulo"><h2>Facultad de Informática de Culiacán</h2></div></div>
        <div class="metricas-admin">
            <section class="tarjeta-metrica">
                <article class="tarjeta-metrica__campo"><h3>alumnos</h3><h2 id="total-alumnos">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>carreras</h3><h2 id="total-carreras">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>materias</h3><h2 id="total-materias">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>grupos</h3><h2 id="total-grupos">...</h2></article>
            </section>
        </div>
        <div class="alta">
            <h2 class="alta__texto">Altas Alumnos</h2>
            <div class="alta__categorias">
                <a class="alta__categorias__categoria" href="alta-alumno"><h3>Dar de Alta Alumnos</h3></a>
                <a class="alta__categorias__categoria" href="alta-alumno-carrera"><h3>Dar de Alta Alumno en Carrera</h3></a>
                <a class="alta__categorias__categoria" href="alta-alumno-grupo"><h3>Dar de Alta Alumno en Grupo</h3></a>
                <!-- La opción "Dar de Alta Alumno en Materia" ya no es necesaria porque se inscribe automáticamente al asignar grupo -->
            </div>
        </div>
    </div>
</main>
<script src="/js/modooscuro.js"></script>
<script src="/js/admin_altas_alumnos.js"></script>
<script src="/js/admin_totales.js"></script>
<script src="/js/admin_alumnos_totales.js"></script>
<script src="/js/notificaciones.js"></script>
</body>
</html>