<?php
    include("conexion_mysql_fotografias.php");

    $conexion = new ConexionBDFotografiasWeb();
    $con = $conexion->getConexion();

    if($con){
        echo "Conexion exitosa a BD_Fotografias_Web";
    }
?>