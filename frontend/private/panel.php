<?php
session_start();

if (empty($_SESSION['id_usuario'])) {
    header('Location: ../login.php?error=expirada');
    exit;
}

$nombreUsuario = $_SESSION['nombre'] ?? 'Usuario';

$dias  = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
$meses = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$fecha = $dias[(int)date('w')] . ', ' . date('d') . ' de ' . $meses[(int)date('n')] . ' ' . date('Y');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel ABCC — Lens Studio</title>
    <link rel="stylesheet" href="../../css/stylesFoto.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">📷 LENS STUDIO</div>
        <nav>
            <ul>
                <li><a href="panel.php">Panel</a></li>
                <li><a href="../index.html">Inicio</a></li>
                <li><a href="../../backend/scripts/cerrar_sesion">Cerrar sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="panel-container">

        <div class="panel-header">
            <h1>Panel de Control — ABCC</h1>
            <div class="user-info">
                <span>👤 <?= htmlspecialchars($nombreUsuario) ?></span>
                <span>📅 <?= $fecha?></span>
            </div>
        </div>

        <h2 class="section-title">Módulos del Sistema</h2>
        
        <div class="abcc-panel" id="panel-clientes">
            <div class="panel-header-row">
                <h3>Clientes</h3>
                <button class="btn-toggle-menu" onclick="toggleMenu('menu-clientes')">
                    Opciones ABCC <span id="icon-menu-clientes">▼</span>
                </button>
            </div>

             <div class="abcc-menu" id="menu-clientes">
                <button class="btn-abcc btn-alta" onclick="mostrarAccion('clientes', 'alta')">Altas</button>
                <button class="btn-abcc btn-baja" onclick="mostrarAccion('clientes', 'baja')">Bajas</button>
                <button class="btn-abcc btn-cambio" onclick="mostrarAccion('clientes', 'cambio')">Cambios</button>
                <button class="btn-abcc btn-consulta" onclick="mostrarAccion('clientes', 'consulta')">Consultas</button>
            </div>

            <div class="panel-content" id="content-clientes">
                <!--formulario -->
            </div>
        </div>

        <div class="abcc-panel" id="panel-fotografos">
            <div class="panel-header-row">
                <h3>Fotógrafos</h3>
                <button class="btn-toggle-menu" onclick="toggleMenu('menu-fotografos')">
                    Opciones ABCC <span id="icon-menu-fotografos">▼</span>
                </button>
            </div>
            
            <div class="abcc-menu" id="menu-fotografos">
                <button class="btn-abcc btn-alta" onclick="mostrarAccion('fotografos', 'alta')">Altas</button>
                <button class="btn-abcc btn-baja" onclick="mostrarAccion('fotografos', 'baja')">Bajas</button>
                <button class="btn-abcc btn-cambio" onclick="mostrarAccion('fotografos', 'cambio')">Cambios</button>
                <button class="btn-abcc btn-consulta" onclick="mostrarAccion('fotografos', 'consulta')">Consultas</button>
            </div>

            <div class="panel-content" id="content-fotografos">
                <!--formulario -->
            </div>
        </div>

         <div class="abcc-panel" id="panel-paquetes">
            <div class="panel-header-row">
                <h3>Paquetes</h3>
                <button class="btn-toggle-menu" onclick="toggleMenu('menu-paquetes')">
                    Opciones ABCC <span id="icon-menu-paquetes">▼</span>
                </button>
            </div>
            
            <div class="abcc-menu" id="menu-paquetes">
                <button class="btn-abcc btn-alta" onclick="mostrarAccion('paquetes', 'alta')">Altas</button>
                <button class="btn-abcc btn-baja" onclick="mostrarAccion('paquetes', 'baja')">Bajas</button>
                <button class="btn-abcc btn-cambio" onclick="mostrarAccion('paquetes', 'cambio')">Cambios</button>
                <button class="btn-abcc btn-consulta" onclick="mostrarAccion('paquetes', 'consulta')">Consultas</button>
            </div>

            <div class="panel-content" id="content-paquetes">
                <!--formulario -->
            </div>
        </div>

        <div class="abcc-panel" id="panel-consultas-evento">
            <div class="panel-header-row">
                <h3>Consultas Eventos</h3>
                <button class="btn-toggle-menu" onclick="toggleMenu('menu-consultas-evento')">
                    Opciones ABCC <span id="icon-menu-consultas-evento">▼</span>
                </button>
            </div>
            <div class="abcc-menu" id="menu-consultas-evento">
                <button class="btn-abcc btn-alta" onclick="mostrarAccion('consultas-evento', 'alta')">Altas</button>
                <button class="btn-abcc btn-baja" onclick="mostrarAccion('consultas-evento', 'baja')">Bajas</button>
                <button class="btn-abcc btn-cambio" onclick="mostrarAccion('consultas-evento', 'cambio')">Cambios</button>
                <button class="btn-abcc btn-busqueda" onclick="mostrarAccion('consultas-evento', 'busqueda')">Busqueda</button>
            </div>
            <div class="panel-content" id="content-consultas-evento">
                <!--formulario-->
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 Lens Studio — Panel de Administración</p>
    </footer>

</body>
</html>