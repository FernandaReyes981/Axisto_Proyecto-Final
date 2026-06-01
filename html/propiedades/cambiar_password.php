<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['debe_cambiar_password']) || $_SESSION['debe_cambiar_password'] !== true) {
    header('Location: ../../index.php');
    exit;
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_password = $_POST['nueva_password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';

    if (empty($nueva_password) || empty($confirmar_password)) {
        $error = 'Debes llenar ambos campos';
    } elseif ($nueva_password !== $confirmar_password) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($nueva_password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        require_once "../../config/database.php";
        $db = conectarDB();
        $hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $usuario_id = $_SESSION['usuario_id'];
        $stmt = $db->prepare("UPDATE usuarios SET contraseña = ?, primer_ingreso = 0 WHERE id = ?");
        $stmt->bind_param("si", $hash, $usuario_id);
        if ($stmt->execute()) {
            unset($_SESSION['debe_cambiar_password']);
            $rol = $_SESSION['rol'];
            if ($rol === 'administrador') $destino = '../admin/admin.php';
            elseif ($rol === 'maestro') $destino = '../maestros/maestro.php';
            else $destino = '../alumnos/alumno.php';
            $mensaje = 'Contraseña actualizada correctamente. Serás redirigido...';
            echo "<script>setTimeout(()=>window.location.href='$destino',2000);</script>";
        } else {
            $error = 'Error al actualizar la contraseña. Intenta de nuevo.';
        }
        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | Cambiar contraseña</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/login.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<button class="btn-toggle" id="toggleModo">
    <img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo">
</button>
<main class="contenedor cambiar-password-container">
    <div class="formulario-login cambiar-password-form">
        <fieldset>
            <legend class="formulario-login__texto">Cambiar contraseña</legend>
            <p class="cambiar-password-aviso">Es tu primer inicio de sesión. Define una nueva contraseña.</p>
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($mensaje): ?>
                <div class="success-message"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="formulario-login__campo">
                    <label for="nueva_password">Nueva contraseña</label>
                    <span>
                        <img src="../../img/pass_icon.png" alt="">
                        <input class="formulario-login__campo__input" type="password" id="nueva_password" name="nueva_password" placeholder="Nueva contraseña" required autofocus>
                    </span>
                </div>
                <div class="formulario-login__campo">
                    <label for="confirmar_password">Confirmar contraseña</label>
                    <span>
                        <img src="../../img/pass_icon.png" alt="">
                        <input class="formulario-login__campo__input" type="password" id="confirmar_password" name="confirmar_password" placeholder="Confirma tu contraseña" required>
                    </span>
                </div>
                <div class="formulario-login__recuperar" style="text-align: center; margin: 1rem 0;">
                    <a href="../../index.php">Volver al inicio de sesión</a>
                </div>
                <button type="submit" class="boton">Actualizar contraseña</button>
            </form>
        </fieldset>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
</body>
</html>