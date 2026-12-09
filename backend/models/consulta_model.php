<?php
class Consulta{
    // id_consulta, fecha_consulta, id_cliente, servicio_solicitado, fecha_evento_solicitado, 
    // hora_evento_solicitado, locacion, id_fotografo_tentativo, id_paquete_tentativo, estimacion

    private $idConsulta;
    private $fechaConsulta;
    private $idCliente;
    private $servicioSolicitado;
    private $fechaEventoSolicitado;
    private $horaEventoSolicitado;
    private $locacion;
    private $idFotografoTentativo;
    private $idPaqueteTentativo;
    private $estimacion;
    private $activo;

    public function __construct($idConsulta = null, $fechaConsulta = null, $idCliente = null, 
                                $servicioSolicitado = null, $fechaEventoSolicitado = null, 
                                $horaEventoSolicitado = null, $locacion = null, 
                                $idFotografoTentativo = null, $idPaqueteTentativo = null, 
                                $estimacion = null, $activo=1) {
        $this->idConsulta = $idConsulta;
        $this->fechaConsulta = $fechaConsulta;
        $this->idCliente = $idCliente;
        $this->servicioSolicitado = $servicioSolicitado;
        $this->fechaEventoSolicitado = $fechaEventoSolicitado;
        $this->horaEventoSolicitado = $horaEventoSolicitado;
        $this->locacion = $locacion;
        $this->idFotografoTentativo = $idFotografoTentativo;
        $this->idPaqueteTentativo = $idPaqueteTentativo;
        $this->estimacion = $estimacion;
        $this->activo= $activo;
    }

    public function getIdConsulta() { return $this->idConsulta; }
    public function getFechaConsulta() { return $this->fechaConsulta; }
    public function getIdCliente() { return $this->idCliente; }
    public function getServicioSolicitado() { return $this->servicioSolicitado; }
    public function getFechaEventoSolicitado() { return $this->fechaEventoSolicitado; }
    public function getHoraEventoSolicitado() { return $this->horaEventoSolicitado; }
    public function getLocacion() { return $this->locacion; }
    public function getIdFotografoTentativo() { return $this->idFotografoTentativo; }
    public function getIdPaqueteTentativo() { return $this->idPaqueteTentativo; }
    public function getEstimacion() { return $this->estimacion; }
    public function getActivo(){return $this->activo;}


    public function setIdConsulta($v) { $this->idConsulta = $v; }
    public function setFechaConsulta($v) { $this->fechaConsulta = $v; }
    public function setIdCliente($v) { $this->idCliente = $v; }
    public function setServicioSolicitado($v) { $this->servicioSolicitado = $v; }
    public function setFechaEventoSolicitado($v) { $this->fechaEventoSolicitado = $v; }
    public function setHoraEventoSolicitado($v) { $this->horaEventoSolicitado = $v; }
    public function setLocacion($v) { $this->locacion = $v; }
    public function setIdFotografoTentativo($v) { $this->idFotografoTentativo = $v; }
    public function setIdPaqueteTentativo($v) { $this->idPaqueteTentativo = $v; }
    public function setEstimacion($v) { $this->estimacion = $v; }
    public function setActivo($v){$this->activo=$v;}
    
     public static function desdeFila($fila) {
        return new Consulta(
            $fila['id_consulta'], $fila['fecha_consulta'], $fila['id_cliente'],
            $fila['servicio_solicitado'], $fila['fecha_evento_solicitado'], $fila['hora_evento_solicitado'],
            $fila['locacion'], $fila['id_fotografo_tentativo'], $fila['id_paquete_tentativo'], $fila['estimacion'],$fila['activo']??1
        );
    }

    public static function desdeJson($d) {
        return new Consulta(
            $d['ic'] ?? null, $d['fc'] ?? null, $d['icli'] ?? null, $d['ss'] ?? null,
            $d['fes'] ?? null, $d['hes'] ?? null, $d['loc'] ?? null, $d['ift'] ?? null, 
            $d['ipt'] ?? null, $d['est'] ?? null, $d ['act'] ?? 1
        );
    }

    public function toArray() {
        return [
            'ic' => $this->idConsulta, 'fc' => $this->fechaConsulta, 'icli' => $this->idCliente,
            'ss' => $this->servicioSolicitado, 'fes' => $this->fechaEventoSolicitado, 
            'hes' => $this->horaEventoSolicitado, 'loc' => $this->locacion, 
            'ift' => $this->idFotografoTentativo, 'ipt' => $this->idPaqueteTentativo, 
            'est' => $this->estimacion, 'act' => $this->activo
        ];
    }
}
?>