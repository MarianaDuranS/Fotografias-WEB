<?php
session_start();

//TOKEN
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

//CAPTCHA
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_recuperar'] = $a + $b;

$mensajesError = [
    'vacio'    => 'Completa todos los campos.',
    'formato'  => 'El correo no tiene un formato valido.',
    'opcion'   => 'Opción no valida.',
    'captcha'  => 'El captcha es incorrecto. Intentalo de nuevo.',
    'csrf'     => 'Solicitud no valida.',
    'servidor' => 'No se pudo procesar la solicitud. Intentalo mas tarde.',
];

$error = $_GET['error'] ?? '';
$textoError = $mensajesError[$error] ?? '';
$textoOk = (($_GET['enviado'] ?? '') === '1')
    ? 'Si el correo esta registrado, recibiras las instrucciones en unos minutos.'
    : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar acceso — Lens Studio</title>
    <link rel="stylesheet" href="../css/stylesFoto.css"><body>

    <header class="navbar">
        <div class="logo">📷 LENS STUDIO</div>
        <nav>
            <ul>
                <li><a href="../index.html">Inicio</a></li>
                <li><a href="./login.php">Iniciar sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2>Recuperar acceso</h2>
        <p class="subtitle">Ingresa tu correo y te enviaremos las instrucciones</p>

        <?php if ($textoError): ?>
            <div class="alert alert-error" role="alert"><?= htmlspecialchars($textoError) ?></div>
        <?php endif; ?>

        <?php if ($textoOk): ?>
            <div class="alert alert-ok" role="status"><?= htmlspecialchars($textoOk) ?></div>
        <?php endif; ?>

        <form action="../backend/scripts/recuperar_acceso.php" method="POST" id="formRecuperar" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="form-group">
                <label for="email">Correo electrónico registrado</label>
                <input type="email" id="email" name="email" placeholder="tu@correo.com" >
            </div>

            <div class="form-group">
                <label for="opcion">¿Qué deseas recuperar?</label>
                <select id="opcion" name="option">
                    <option value="ambos">Usuario y contraseña</option>
                    <option value="usuario">Solo usuario</option>
                    <option value="password">Solo contraseña</option>
                </select>
            </div>

             <div class="form-group">
                <label for="captcha">¿Cuanto es <?= $a ?> + <?= $b ?>?</label>
                <input type="text" id="captcha" name="captcha" inputmode="numeric" autocomplete="off">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Enviar instrucciones</button>
        </form>

        <p class="form-footer">
            ¿Recordaste tu contraseña? <a href="./login.php">Volver al login</a>
        </p>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/livevalidation_standalone.compressed.js"></script>
    <script src="../js/validar_recuperar.js"></script>

</body>
</html>