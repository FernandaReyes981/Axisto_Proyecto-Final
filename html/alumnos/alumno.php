<?php
session_start();

if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    header('Location: ../../index.php');
    exit;
}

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | INICIO ALUMNO</title>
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
    <button class="btn-toggle" id="toggleModo">
        <img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo">
    </button>
</header>
<main class="contenedor">
    <div class="menu-lateral">
        <aside class="menu-lateral__contenido">
            <div class="perfil">
                <img class="perfil__foto" src="<?php echo $foto_src; ?>" alt="foto de perfil">
                <div class="perfil__bienvenida">
                    <h3>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h3>
                </div>
            </div>
            <nav class="menu-lateral__navegacion">
                <a href="alumno.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                    <span>inicio</span>
                </a>
                <a href="alumno-asistencias.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg>
                    <span>asistencias</span>
                </a>
                <a href="alumno-justificante.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg>
                    <span>justificantes</span>
                </a>
                <a href="alumno-perfil.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg>
                    <span>perfil</span>
                </a>
                <a href="#" id="btnEscanearQR" class="menu-lateral__navegacion__link btn-escanear-nav">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/>
                        <path d="M7 17l0 .01"/>
                        <path d="M14 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/>
                        <path d="M7 7l0 .01"/>
                        <path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4"/>
                        <path d="M17 7l0 .01"/>
                        <path d="M14 14l3 0"/>
                        <path d="M20 14l0 .01"/>
                        <path d="M14 14l0 3"/>
                        <path d="M14 20l3 0"/>
                        <path d="M17 17l3 0"/>
                        <path d="M20 17l0 3"/>
                    </svg>
                    <span>escanear QR</span>
                </a>
            </nav>
            <div class="botones">
                <a href="../cerrar_sesion.php" class="cerrar-sesion">salir
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg>
                </a>
            </div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad">
            <img class="facultad__logo" src="../../img/FIC.png" alt="facultad">
            <div class="facultad__titulo">
                <h2>Facultad de Informática de Culiacán</h2>
                <h3>Mis materias</h3>
            </div>
        </div>
        <section class="materias" id="materias-container"></section>
    </div>
</main>

<!-- Librería QR -->
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="../../js/modooscuro.js"></script>
<script src="../../js/alumnos.js"></script>

<!-- Escáner con mensajes visibles en pantalla y consola para depuración -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnEscanearQR');
    if (!btn) return;

    btn.addEventListener('click', function(e) {
        e.preventDefault();

        function mostrarMensaje(modal, texto, esError = false) {
            const p = modal.querySelector('.mensaje');
            if (p) {
                p.textContent = texto;
                p.style.color = esError ? 'red' : 'blue';
                p.style.fontSize = '14px';
                p.style.marginTop = '10px';
            }
            console.log(texto);
        }

        if (typeof Html5Qrcode === 'undefined') {
            alert('Librería QR no cargada. Recarga la página.');
            return;
        }

        // Verificar soporte de cámara
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert('Tu navegador no soporta acceso a cámara. Usa Chrome/Edge.');
            return;
        }

        // Crear modal con tus clases CSS
        const modal = document.createElement('div');
        modal.className = 'modal-escaner';
        const content = document.createElement('div');
        content.className = 'modal-escaner-content';
        content.innerHTML = `
            <h3>Escanear QR</h3>
            <div id="qr-reader" style="width:100%; min-height:250px;"></div>
            <button class="btn-cerrar">Cerrar</button>
            <p class="mensaje">Iniciando...</p>
        `;
        modal.appendChild(content);
        document.body.appendChild(modal);

        const cerrarBtn = content.querySelector('.btn-cerrar');
        let scanner = null;
        let scanning = false;

        const limpiar = () => {
            if (scanner && scanning) {
                scanner.stop().catch(() => {});
            }
            if (modal.parentNode) modal.remove();
        };
        cerrarBtn.onclick = limpiar;

        // Función para iniciar el escáner (después de permiso)
        async function iniciarEscaner() {
            mostrarMensaje(modal, 'Solicitando acceso a cámara...');
            scanner = new Html5Qrcode("qr-reader");
            const config = {
                fps: 10,
                qrbox: function(viewfinderWidth, viewfinderHeight) {
                    let size = Math.min(viewfinderWidth, viewfinderHeight) * 0.7;
                    return { width: size, height: size };
                }
            };
            try {
                // Intentar cámara trasera
                await scanner.start({ facingMode: "environment" }, config,
                    (decodedText) => {
                        if (scanning) {
                            scanning = false;
                            mostrarMensaje(modal, 'Registrando asistencia...');
                            scanner.stop().catch(() => {});
                            fetch('../propiedades/registrar_asistencia.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ qr_data: decodedText })
                            })
                            .then(r => r.json())
                            .then(data => {
                                mostrarMensaje(modal, data.message, data.status !== 'success');
                                if (data.status === 'success') {
                                    setTimeout(limpiar, 2000);
                                } else {
                                    setTimeout(limpiar, 3000);
                                }
                            })
                            .catch(() => {
                                mostrarMensaje(modal, 'Error de conexión al servidor', true);
                                setTimeout(limpiar, 3000);
                            });
                        }
                    },
                    (err) => console.debug(err)
                );
                scanning = true;
                mostrarMensaje(modal, 'Cámara activa. Apunta al QR.');
            } catch (err) {
                console.error(err);
                let errorMsg = 'Error al iniciar cámara: ';
                if (err.name === 'NotAllowedError') {
                    errorMsg += 'Permiso denegado. Concede acceso.';
                } else if (err.name === 'OverconstrainedError') {
                    errorMsg = 'Cámara trasera no disponible. Intentando cámara frontal...';
                    mostrarMensaje(modal, errorMsg, true);
                    try {
                        await scanner.start({ facingMode: "user" }, config,
                            (decodedText) => { /* mismo callback de éxito */ },
                            (err) => console.debug(err)
                        );
                        scanning = true;
                        mostrarMensaje(modal, 'Cámara frontal activa. Apunta al QR.');
                        return;
                    } catch (err2) {
                        errorMsg = 'No se pudo acceder a ninguna cámara.';
                    }
                } else {
                    errorMsg += err.message;
                }
                mostrarMensaje(modal, errorMsg, true);
                setTimeout(limpiar, 5000);
            }
        }

        // Primero pedir permiso explícito (esto muestra el diálogo en móvil)
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                stream.getTracks().forEach(track => track.stop());
                iniciarEscaner();
            })
            .catch(err => {
                console.error(err);
                let errorMsg = 'Permiso de cámara denegado. ';
                if (err.name === 'NotAllowedError') {
                    errorMsg += 'Concede acceso en la configuración del navegador.';
                } else {
                    errorMsg += err.message;
                }
                mostrarMensaje(modal, errorMsg, true);
                setTimeout(limpiar, 4000);
            });
    });
});
</script>
</body>
</html>