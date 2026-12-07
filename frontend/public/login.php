<?php
session_start();

//TOKEN
if(empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

//CAPTCHA
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_respuesta'] = $a + $b;

$mensajesError = [
    'credenciales'=> 'El correo o la contraseña son incorrectos',
    'captcha'=> 'El captcha es incorrecto. Intentalo de nuevo.',
    'csrf'         => 'Solicitud no valida',
    'expirada'     => 'Tu sesion expiro. Inicia sesion de nuevo.',
    'vacio'        => 'Completa todos los campos.',


];
$error = $_GET['error'] ?? '';
$textoError = $mensajesError[$error] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión — Lens Studio</title>
    <link rel="stylesheet" href="../css/stylesFoto.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">📷LENS STUDIO</div>
        <nav>
            <ul>
                <li><a href="./index.html">Inicio</a></li>
                <li><a href="./registro.php">Registrarse</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2>Iniciar Sesión</h2>
        <p class="subtitle">Accede a tu panel de gestión fotográfica</p>

        <?php if ($textoError): ?>
            <div class="alert alert-error" role="alert">
                <?= htmlspecialchars($textoError) ?>
            </div>
        <?php endif; ?>

        <form action="../backend/scripts/validar_usuario.php" method="POST" id="formLogin">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="contraseña" required>
            </div>

            <div class="form-group">
                <label for="captcha">¿Cuanto es <?= $a ?> + <?= $b ?>?</label>
                <input type="text" id="captcha" name="captcha" inputmode="numeric" autocomplete="off" required>
            </div>

            <div class="form-group" style="display:flex; justify-content:space-between; align-items:center;">
                <a href="./recuperar.php" style="font-size:0.85rem;">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Entrar</button>
        </form>

        <p class="form-footer">
            ¿No tienes cuenta? <a href="./registro.php">Regístrate aquí</a>
        </p>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/livevalidation_standalone.compressed.js"></script>
    <script src="../js/validar_login.js"></script>

</body>
</html>