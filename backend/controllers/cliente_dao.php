<?php

require_once __DIR__ . '/../config/database/conexion_mysql_fotografias.php';
require_once __DIR__ . '/../models/cliente_model.php';

class ClienteDAO{
    private $conexion;
    public function __construct() {
        $objetoConexion = new ConexionBDFotografiasWeb();
        $this->conexion = $objetoConexion->getConexion();
    }

    // ALTAS

    // id_cliente, nombre, primer_ap, segundo_ap, direccion, telefono, email, tipoCliente
    public function agregarCliente(Cliente $c){
        $sql="INSERT INTO clientes
        (nombre, primer_ap, segundo_ap, direccion, telefono, email, tipo_cliente)
        VALUES(:idCliente, :nombre, :primerAp, :segundoAp, :direccion, :telefono, :email, :tipoCliente)";

         $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([              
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

public function eliminarCliente($idCliente){
    $sql = "DELETE FROM clientes WHERE id_cliente = :idCliente";

    $stmt = $this->conexion->prepare($sql);
    $res = $stmt -> execute([':idCliente' => $idCliente]);

    return $res;
}
//CAMBIOS

public function modificarCliente(Cliente $c){
    $sql = "UPDATE clientes SET
    nombre = :nombre,
    primer_ap =:primerAp,
    segundo_ap = :segundoAp,
    direccion = :direccion,
    telefono = :telefono,
    email = :email,
    tipo_cliente = :tipoCliente
    WHERE id_cliente = :idCliente";

    $stmt = $this ->conexion->prepare($sql);
    $res = $stmt->execute([
        ':nombre' => $c->getNombre(),
        ':primerAp' => $c->getPrimerAp(),
        ':segundoAp' => $c->getSegundoAp(),
        ':direccion' => $c->getDireccion(),
        ':telefono' => $c->getTelefono(),
        ':email' => $c->getEmail(),
        ':tipoCliente' => $c->getTipoCliente(),
        ':idCliente' => $c->getIdCliente()
    ]);
    return $res;
}
//CONSULTAS

public function mostrarCliente(){
    $sql = "SELECT * FROM clientes";

    $filas = $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $clientes = [];
        foreach ($filas as $fila) {
            $clientes[] = Cliente::desdeFila($fila);
        }
        return $clientes;
}
public function obtenerClientePorId(){
    $sql = "SELECT * FROM clientes WHERE id_cliente = :idCliente";
    
    $stmt = $this->conexion->prepare($sql);
    $stmt->execute([':idCliente' => $idCliente]);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fila) {
        return Cliente::desdeFila($fila);
    }
    return null;
}
}

?>