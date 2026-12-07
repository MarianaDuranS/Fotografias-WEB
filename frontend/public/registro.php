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
                <li><a href="index.html">Inicio</a></li>
                <li><a href="login.html">Iniciar sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2>Registro de Usuario</h2>
        <p class="subtitle">Crea tu cuenta para acceder al sistema</p>

        <form action="login.html" method="GET">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" placeholder="Tu nombre" required>
            </div>

            <div class="form-group">
                <label for="primerAp">Primer apellido</label>
                <input type="text" id="primerAp" placeholder="Apellido paterno" required>
            </div>

            <div class="form-group">
                <label for="segundoAp">Segundo apellido</label>
                <input type="text" id="segundoAp" placeholder="Apellido materno">
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" placeholder="tu@correo.com" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" placeholder="+52 555 123 4567" required>
            </div>

            <div class="form-group">
                <label for="tipoUsuario">Tipo de usuario</label>
                <select id="tipoUsuario" required>
                    <option value="">Selecciona una opción</option>
                    <option value="administrador">Administrador</option>
                    <option value="fotografo">Fotógrafo</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" placeholder="Mínimo 8 caracteres" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirmar contraseña</label>
                <input type="password" id="confirmPassword" placeholder="Repite la contraseña" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Registrarme</button>
        </form>

        <p class="form-footer">
            ¿Ya tienes cuenta? <a href="login.html">Iniciar sesión</a>
        </p>
    </div>

</body>
</html>