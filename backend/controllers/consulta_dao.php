<?php
    require_once __DIR__ . '/../config/database/conexion_mysql_fotografias.php';
    require_once __DIR__ . '/../models/consulta_model.php';

    class ConsultaDAO{
        private $conexion;

        public function __construct() {
        $objetoConexion = new ConexionBDFotografiasWeb();
        $this->conexion = $objetoConexion->getConexion();
    }

    //ALTAS
    //
    public function agregarConsulta(Consulta $c) {
         $sql = "INSERT INTO consultas 
                (fecha_consulta, id_cliente, servicio_solicitado, fecha_evento_solicitado, 
                 hora_evento_solicitado, locacion, id_fotografo_tentativo, id_paquete_tentativo, estimacion, activo) 
                VALUES (:fecha_consulta, :id_cliente, :servicio_solicitado, :fecha_evento_solicitado, 
                        :hora_evento_solicitado, :locacion, :id_fotografo_tentativo, :id_paquete_tentativo, :estimacion, 1)";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':fecha_consulta'          => $c->getFechaConsulta(),
            ':id_cliente'              => $c->getIdCliente(),
            ':servicio_solicitado'     => $c->getServicioSolicitado(),
            ':fecha_evento_solicitado' => $c->getFechaEventoSolicitado(),
            ':hora_evento_solicitado'  => $c->getHoraEventoSolicitado(),
            ':locacion'                => $c->getLocacion(),
            ':id_fotografo_tentativo'  => $c->getIdFotografoTentativo(),
            ':id_paquete_tentativo'    => $c->getIdPaqueteTentativo(),
            ':estimacion'              => $c->getEstimacion()
        ]);
        return $res;
    }

    //BAJAS
    public function eliminarConsulta($idConsulta) {
        $sql = "UPDATE consultas SET activo = 0 WHERE id_consulta = :id_consulta";

        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([':id_consulta' => $idConsulta]);
        
        return $res;
    }

    //CAMBIOS
    public function modificarConsulta(Consulta $c) {
        $sql = "UPDATE consultas SET 
                fecha_consulta = :fecha_consulta,
                id_cliente = :id_cliente,
                servicio_solicitado = :servicio_solicitado,
                fecha_evento_solicitado = :fecha_evento_solicitado,
                hora_evento_solicitado = :hora_evento_solicitado,
                locacion = :locacion,
                id_fotografo_tentativo = :id_fotografo_tentativo,
                id_paquete_tentativo = :id_paquete_tentativo,
                estimacion = :estimacion
                WHERE id_consulta = :id_consulta";
        $stmt = $this->conexion->prepare($sql);
        $res = $stmt->execute([
            ':fecha_consulta'          => $c->getFechaConsulta(),
            ':id_cliente'              => $c->getIdCliente(),
            ':servicio_solicitado'     => $c->getServicioSolicitado(),
            ':fecha_evento_solicitado' => $c->getFechaEventoSolicitado(),
            ':hora_evento_solicitado'  => $c->getHoraEventoSolicitado(),
            ':locacion'                => $c->getLocacion(),
            ':id_fotografo_tentativo'  => $c->getIdFotografoTentativo(),
            ':id_paquete_tentativo'    => $c->getIdPaqueteTentativo(),
            ':estimacion'              => $c->getEstimacion(),
            ':id_consulta'             => $c->getIdConsulta()
        ]);

        return $res;
    }

    //CONSULTAS

     public function mostrarConsultasConDetalles() {
        $sql = "SELECT 
                    c.id_consulta,
                    c.fecha_consulta,
                    CONCAT(cl.nombre, ' ', cl.primer_ap, ' ', IFNULL(cl.segundo_ap, '')) AS nombre_completo_cliente,
                    CONCAT(f.nombre, ' ', f.primer_ap) AS nombre_fotografo,
                    p.descripcion AS nombre_paquete,
                    c.servicio_solicitado,
                    c.fecha_evento_solicitado,
                    c.hora_evento_solicitado,
                    c.locacion,
                    c.estimacion
                FROM consultas c
                INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                INNER JOIN fotografos f ON c.id_fotografo_tentativo = f.id_fotografo
                INNER JOIN paquetes p ON c.id_paquete_tentativo = p.num_paquete
                WHERE c.activo = 1 AND cl.activo = 1 AND f.activo = 1 AND p.activo = 1
                ORDER BY c.id_consulta DESC";

        $stmt = $this ->conexion->query($sql);
        $consultas = $stmt ->fetchAll(PDO::FETCH_ASSOC);
        
        return $consultas;
    }

    public function obtenerConsultaPorId($idConsulta) {
        $sql = "SELECT * FROM consultas WHERE id_consulta = :id_consulta AND activo = 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':id_consulta' => $idConsulta]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        $consulta = null;
        if ($fila) {
            $consulta = Consulta::desdeFila($fila);
        }
        return $consulta;
    }

    //Auxiliares para formularios
    
    public function obtenerClientesParaSelect() {
        $sql = "SELECT id_cliente, CONCAT(nombre, ' ', primer_ap, ' ', IFNULL(segundo_ap, '')) AS nombre_completo 
                FROM clientes WHERE activo = 1 ORDER BY nombre ASC";
        
        $stmt = $this->conexion->query($sql);
        $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $clientes;
    }

     public function obtenerFotografosParaSelect() {
        $sql = "SELECT id_fotografo, CONCAT(nombre, ' ', primer_ap) AS nombre_completo, tipo_fotografo 
                FROM fotografos WHERE activo = 1 ORDER BY nombre ASC";
        
        $stmt = $this->conexion->query($sql);
        $fotografos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $fotografos;
    }

    public function obtenerPaquetesParaSelect() {
        $sql = "SELECT num_paquete, descripcion, precio 
                FROM paquetes WHERE activo = 1 ORDER BY num_paquete ASC";
        
        $stmt = $this->conexion->query($sql);
        $paquetes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $paquetes;
    }

}
?>