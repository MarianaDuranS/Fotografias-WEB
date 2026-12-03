<?php

require_once __DIR__ . '/../config/database/conexion_mysql_fotografias.php';
require_once __DIR__ . '/../models/cliente_model.php';

class ClienteDAO{
    public function __construct() {
        $objetoConexion = new ConexionBDEscuela();
        $this->conexion = $objetoConexion->getConexion();
    }

    // ALTAS

    // id_cliente, nombre, primer_ap, segundo_ap, direccion, telefono, email, tipoCliente
    public function agregarCliente(Cliente $c){
        $sql="INSERT INTO clientes
        (id_cliente, nombre, primer_ap, segundo_ap, direccion, telefono, email, tipoCliente)
        VALUES(:idCliente, :nombre, :primerAp, :segundoAp, :direccion, :telefono, :email, :tipoCliente)";
    }

    $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':idCliente' => $c->getIdCliente(),               
            ':nombre' => $c->getNombre(),
            ':primerAp' => $c->getPrimerAp(),
            ':segundoAp' => $c->getSegundoAp(),
            ':direccion' => $c->getDireccion(),
            ':telefono' => $c->getTelefono(),
            ':email' => $c->getEmail(),
            ':tipoCliente' => $c->getTipoCliente(),
        ]);
        return $res;
}


// BAJAS

//CAMBIOS

//CONSULTAS



?>