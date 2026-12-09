<?php
require_once __DIR__ . '/../config/database/conexion_mysql_fotografias.php';
require_once __DIR__ . '/../models/fotografo_model.php';

class FotografoDAO{
    private $conexion;

    public function __construct() {
        $objetoConexion = new ConexionBDFotografiasWeb();
        $this->conexion = $objetoConexion->getConexion();
    }

    //ALTAS
    public function agregarFotografo(Fotografo $f){
        $sql = "INSERT INTO fotografos 
                (nombre, primer_ap, segundo_ap, telefono, direccion, tipo_fotografo) 
                VALUES (:nombre, :primerAp, :segundoAp, :telefono, :direccion, :tipoFotografo)";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':nombre'        => $f->getNombre(),
            ':primerAp'      => $f->getPrimerAp(),
            ':segundoAp'     => $f->getSegundoAp(),
            ':telefono'      => $f->getTelefono(),
            ':direccion'     => $f->getDireccion(),
            ':tipoFotografo' => $f->getTipoFotografo()
        ]);

         return $res;
    }
    //BAJAS
    public function eliminarFotografo($idFotografo){
        $sql = "DELETE FROM fotografos WHERE id_fotografo = :id_fotografo";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([':id_fotografo' => $idFotografo]);

        return $res;
    }
    //CAMBIOS
    public function modificarFotografo(Fotografo $f){
         $sql = "UPDATE fotografos SET 
                nombre = :nombre, 
                primer_ap = :primerAp, 
                segundo_ap = :segundoAp, 
                telefono = :telefono, 
                direccion = :direccion, 
                tipo_fotografo = :tipoFotografo 
                WHERE id_fotografo = :id_fotografo";
        
        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':nombre'        => $f->getNombre(),
            ':primerAp'      => $f->getPrimerAp(),
            ':segundoAp'     => $f->getSegundoAp(),
            ':telefono'      => $f->getTelefono(),
            ':direccion'     => $f->getDireccion(),
            ':tipoFotografo' => $f->getTipoFotografo(),
            ':id_fotografo'  => $f->getIdFotografo()
        ]);

        return $res;

    }

    //CONSULTAS

    public function mostrarFotografo(){
         $sql = "SELECT * FROM fotografos ORDER BY nombre ASC";

        $filas = $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $fotografos = [];
        
        foreach ($filas as $fila) {
            $fotografos[] = Fotografo::desdeFila($fila);
        }
        
        return $fotografos;
    }

    public function obtenerFotografoPorId($idFotografo) {
        $sql = "SELECT * FROM fotografos WHERE id_fotografo = :id_fotografo";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':id_fotografo' => $idFotografo]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $fotografo = null;
        if ($fila) {
            $fotografo = Fotografo::desdeFila($fila);
        }
        
        return $fotografo;
    }
}
?>