<?php
    require_once __DIR__ . '/../config/database/conexion_mysql_fotografias.php';
    require_once __DIR__ . '/../models/paquete_model.php';

class PaqueteDAO{
    private $conexion;

    public function __construct() {
        $objetoConexion = new ConexionBDFotografiasWeb();
        $this->conexion = $objetoConexion->getConexion();
    }
    //ALTAS
    public function agregarPaquete(Paquete $p){
       $sql = "INSERT INTO paquetes 
                (descripcion, contenido, precio) 
                VALUES (:descripcion, :contenido, :precio)";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':descripcion' => $p->getDescripcion(),
            ':contenido'   => $p->getContenido(),
            ':precio'      => $p->getPrecio()
        ]);

        return $res;
    }
    //BAJAS
    public function eliminarPaquete($numPaquete){
        $sql = "DELETE FROM paquetes WHERE num_paquete = :num_paquete";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([':num_paquete' => $numPaquete]);

        return $res;
    }
    //CAMBIOS
    public function modificarPaquete(Paquete $p) {
        $sql = "UPDATE paquetes SET 
                descripcion = :descripcion, 
                contenido = :contenido, 
                precio = :precio 
                WHERE num_paquete = :num_paquete";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':descripcion' => $p->getDescripcion(),
            ':contenido'   => $p->getContenido(),
            ':precio'      => $p->getPrecio(),
            ':num_paquete' => $p->getNumPaquete()
        ]);

        return $res;
    }
    //CONSULTAS
    public function mostrarPaquetes() {
        $sql = "SELECT * FROM paquetes ORDER BY precio ASC";

        $filas = $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $paquetes = [];
        
        foreach ($filas as $fila) {
            $paquetes[] = Paquete::desdeFila($fila);
        }
        
        return $paquetes;
    }

    public function obtenerPaquetePorId($numPaquete) {
        $sql = "SELECT * FROM paquetes WHERE num_paquete = :num_paquete";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':num_paquete' => $numPaquete]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $paquete = null;
        if ($fila) {
            $paquete = Paquete::desdeFila($fila);
        }
        
        return $paquete;
        }

}
    
?>