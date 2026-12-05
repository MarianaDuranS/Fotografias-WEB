<?php
class Cliente{
    // id_cliente, nombre, primer_ap, segundo_ap, direccion, telefono, email, tipoCliente
    private $idCliente;
    private $nombre;
    private $primerAp;
    private $segundoAp;
    private $direccion;
    private $telefono;
    private $email;
    private $tipoCliente;

    public function __construct($idCliente = null , $nombre = null,
    $primerAp = null, $segundoAp = null, $direccion= null, $telefono = null,
    $email = null, $tipoCliente){
        $this-> idCliente = $idCliente;
        $this-> nombre = $nombre;
        $this->primerAp = $primerAp;
        $this->segundoAp = $segundoAp;
        $this->direccion= $direccion;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->tipoCliente= $tipoCliente;
    }

    public function getIdCliente(){return $this->idCliente;}
    public function getNombre(){return $this->nombre;}
    public function getPrimerAp(){return $this->primerAp;}
    public function getSegundoAp(){return $this->segundoAp;}
    public function getDireccion(){return $this->direccion;}
    public function getTelefono(){return $this->telefono;}
    public function getEmail(){return $this->email;}
    public function getTipoCliente(){return $this->tipoCliente;}

    public setIdCliente($v){$this->idCliente=$v;}
    public setNombre($v){$this->nombre=$v;}
    public setPrimerAp($v){$this->primerAp=$v;}
    public setSegundoAp($v){$this->segundoAp=$v;}
    public setDireccion($v){$this->direccion=$v;}
    public setTelefono($v){$this->telefono=$v;}
    public setEmail($v){$this->email=$v;}
    public setTipoCliente($v){$this->tipoCliente=$v;}


    public static function desdeFila($fila) {
        return new Cliente($fila['id_Cliente'], $fila['nombre'], $fila['primer_Ap'],
            $fila['segundo_Ap'], $fila['direccion'], $fila['telefono'], $fila['email'], $fila['tipo_Cliente']);
    }

     public static function desdeJson($d) {
        return new Cliente($d['ic'] ?? null, $d['n'] ?? null, $d['pa'] ?? null,
            $d['sa'] ?? null, $d['d'] ?? null, $d['t'] ?? null,$d['e'] ?? null, $d['tc'] ?? null);
    }

    public function toArray() {
        return [
            'ic' => $this->idCliente, 'n' => $this->nombre, 'pa' => $this->primerAp,
            'sa' => $this->segundoAp, 'd' => $this->direccion,
            't' => $this->telefono, 'e' => $this->email,
            'tc' => $this->tipoCliente
        ];
    }
}
?>