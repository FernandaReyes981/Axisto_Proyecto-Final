<?php
require "config/database.php";
$db = conectarDB();

$errores = [];
$login_exitoso = false;
$redirigirA = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = filter_var($_POST["correo"], FILTER_VALIDATE_EMAIL);
    $contraseña = $_POST["contraseña"];

    if (!$correo) $errores[] = "Debes ingresar un correo válido.";
    if (!$contraseña) $errores[] = "Debes ingresar la contraseña";

    if (empty($errores)) {
        $query = "SELECT u.id, u.correo, u.contraseña, u.primer_ingreso, r.rol 
                  FROM usuarios u
                  INNER JOIN roles r ON u.roles_id = r.id
                  WHERE u.correo = ?";
        $consulta_usuario = $db->prepare($query);
        $consulta_usuario->bind_param("s", $correo);
        $consulta_usuario->execute();
        $resultado = $consulta_usuario->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            if (password_verify($contraseña, $usuario['contraseña'])) {
                session_start();
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['correo'] = $usuario['correo'];
                $_SESSION['rol'] = $usuario['rol'];
                $_SESSION['login'] = true;

                // Obtener nombre, apellido y foto según el rol
                $rol = $usuario['rol'];
                if ($rol === 'alumno') {
                    $queryDatos = "SELECT nombre, apellido, foto FROM alumno WHERE usuarios_id = ?";
                } elseif ($rol === 'maestro') {
                    $queryDatos = "SELECT nombre, apellido, foto FROM maestro WHERE usuarios_id = ?";
                } else {
                    // administrador
                    $_SESSION['nombre'] = 'Administrador';
                    $_SESSION['apellido'] = '';
                    $_SESSION['foto'] = null;
                }
                if (isset($queryDatos)) {
                    $stmtDatos = $db->prepare($queryDatos);
                    $stmtDatos->bind_param("i", $usuario['id']);
                    $stmtDatos->execute();
                    $datos = $stmtDatos->get_result()->fetch_assoc();
                    $_SESSION['nombre'] = $datos['nombre'] ?? '';
                    $_SESSION['apellido'] = $datos['apellido'] ?? '';
                    $_SESSION['foto'] = $datos['foto'] ?? null;
                    $stmtDatos->close();
                }

                $esPrimerIngreso = ($usuario['primer_ingreso'] == 1);
                if ($esPrimerIngreso) {
                    $_SESSION['debe_cambiar_password'] = true;
                    $redirigirA = 'html/propiedades/cambiar_password.php';
                } else {
                    if ($_SESSION['rol'] === 'administrador') $redirigirA = 'html/admin/admin.php';
                    elseif ($_SESSION['rol'] === 'maestro') $redirigirA = 'html/maestros/maestro.php';
                    else $redirigirA = 'html/alumnos/alumno.php';
                }
                $login_exitoso = true;
            } else $errores[] = "La contraseña es incorrecta";
        } else $errores[] = "El usuario no existe";
        $consulta_usuario->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AXisto | LOGIN</title>
    <link rel="shortcut icon" href="img/axisto_ico.png" type="image/x-icon">
    <link rel="stylesheet" href="css/normalize.css">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
    <button class="btn-toggle" id="toggleModo">
        <img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo">
    </button>
    <main class="contenedor">
        <div class="contenedor-login">
            <div class="contenedor-login__bienvenida">
                <h2>Bienvenido a</h2>
                <img class="contenedor-login__logo" src="img/axisto_logo.png" alt="Logo AXisto">
                <p class="contenedor-login__slogan">Sistema de Control de Asistencias</p>
            </div>
            <form class="formulario-login validar-cliente" id="form-login" method="POST" action="index.php">
                <?php foreach ($errores as $error): ?>
                    <div style="background:#fee2e2; color:#991b1b; padding:1.2rem; border-radius:1rem; margin-bottom:2rem; text-align:center;"><?php echo $error; ?></div>
                <?php endforeach; ?>
                <fieldset>
                    <legend class="formulario-login__texto">Inicia sesión con tu cuenta</legend>
                    <div class="formulario-login__campo">
                        <label for="correo">Correo institucional</label>
                        <span>
                            <img src="img/user_icon.png" alt="">
                            <input class="formulario-login__campo__input" type="email" id="correo" name="correo" placeholder="correo@info.uas.edu.mx" required>
                        </span>
                    </div>
                    <div class="formulario-login__campo">
                        <label for="contraseña">Contraseña</label>
                        <span>
                            <img src="img/pass_icon.png" alt="">
                            <input class="formulario-login__campo__input" type="password" id="contraseña" name="contraseña" placeholder="contraseña" required>
                        </span>
                    </div>
                    <div class="formulario-login__recuperar"><a href="#">¿Olvidaste tu contraseña?</a></div>
                    <div><button type="submit" class="boton">Iniciar Sesión</button></div>
                </fieldset>
            </form>
        </div>
    </main>
    <script src="js/login.js"></script>
    <script src="js/modooscuro.js"></script>
    <?php if ($login_exitoso): ?>
        <script>
            document.querySelector('.contenedor-login').style.display = 'none';
            mostrarMensajeExito();
            setTimeout(() => window.location.href = '<?php echo $redirigirA; ?>', 1500);
        </script>
    <?php endif; ?>
</body>
</html>