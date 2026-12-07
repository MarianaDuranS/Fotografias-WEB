<?php
session_start();

//TOKEN
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

//CAPTACHA
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_registro'] = $a + $b;

$mensajesError = [
    'vacio'     => 'Completa todos los campos.',
    'formato'   => 'Revisa el formato de tus datos',
    'password'  => 'La contraseña debe tener minimo 8 caracteres, con letras y numeros.',
    'confirmar' => 'Las contraseñas no coinciden.',
    'tipo'      => 'Tipo de usuario no valido.',
    'captcha'   => 'El captcha es incorrecto. Intentalo de nuevo.',
    'csrf'      => 'Solicitud no valida.',
    'existe'    => 'Ya existe una cuenta con ese correo.',
    'servidor'  => 'No se pudo completar el registro. Intentalo mas tarde.',
];
$error = $_GET['error'] ?? '';
$textoError = $mensajesError[$error] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario — Lens Studio</title>
    <link rel="stylesheet" href="../css/stylesFoto.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">📷 LENS STUDIO</div>
        <nav>
            <ul>
                <li><a href="./index.html">Inicio</a></li>
                <li><a href="./login.php">Iniciar sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2>Registro de Usuario</h2>
        <p class="subtitle">Crea tu cuenta para acceder al sistema</p>

        <?php if ($textoError): ?>
            <div class="alert alert-error" role="alert">
                <?= htmlspecialchars($textoError) ?>
            </div>
        <?php endif; ?>

        <form action="../backend/scripts/registrar_usuario.php" method="POST" id="formRegistro" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre">
            </div>

            <div class="form-group">
                <label for="primerAp">Primer apellido</label>
                <input type="text" id="primerAp" name="primer_apellido" placeholder="Primer Apellido">
            </div>

            <div class="form-group">
                <label for="segundoAp">Segundo apellido</label>
                <input type="text" id="segundoAp" name="segundo_apellido" placeholder="Segundo apellido (opcional)">
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="tu@correo.com">
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="10 digitos">
            </div>

            <div class="form-group">
                <label for="tipoUsuario">Tipo de usuario</label>
                <select id="tipoUsuario" name="tipo_usuario">
                    <option value="">Selecciona una opción</option>
                    <option value="administrador">Administrador</option>
                    <option value="fotografo">Fotógrafo</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres">
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirmar contraseña</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Repite la contraseña">
            </div>

            <div class="form-group">
                <label for="captcha">¿Cuanto es <?= $a ?> + <?= $b ?>?</label>
                <input type="text" id="captcha" name="captcha" inputmode="numeric" autocomplete="off">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Registrarme</button>
        </form>

        <p class="form-footer">
            ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
        </p>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/livevalidation_standalone.compressed.js"></script>
    <script src="../js/validar_registro.js"></script>

</body>
</html>