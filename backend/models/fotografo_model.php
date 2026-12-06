<?phpphp
class Fotografo{
    // id_fotografo, nombre, primer_ap, segundo_ap, telefono, direccion, tipo_fotografo

    private $idFotografo;
    private $nombre;
    private $primerAp;
    private $segundoAp;
    private $telefono;
    private $direccion;
    private $tipoFotografo;
    
    public function __construct($idFotografo = null, $nombre = null, $primerAp = null, 
                                $segundoAp = null, $telefono = null, $direccion = null, 
                                $tipoFotografo = null) {
        $this->idFotografo = $idFotografo;
        $this->nombre = $nombre;
        $this->primerAp = $primerAp;
        $this->segundoAp = $segundoAp;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->tipoFotografo = $tipoFotografo;
    }

    public function getIdFotografo() { return $this->idFotografo; }
    public function getNombre() { return $this->nombre; }
    public function getPrimerAp() { return $this->primerAp; }
    public function getSegundoAp() { return $this->segundoAp; }
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getTipoFotografo() { return $this->tipoFotografo; }

    public function setIdFotografo($v) { $this->idFotografo = $v; }
    public function setNombre($v) { $this->nombre = $v; }
    public function setPrimerAp($v) { $this->primerAp = $v; }
    public function setSegundoAp($v) { $this->segundoAp = $v; }
    public function setTelefono($v) { $this->telefono = $v; }
    public function setDireccion($v) { $this->direccion = $v; }
    public function setTipoFotografo($v) { $this->tipoFotografo = $v; }

    public static function desdeFila($fila) {
        return new Fotografo(
            $fila['id_fotografo'], $fila['nombre'], $fila['primer_ap'],
            $fila['segundo_ap'], $fila['telefono'], $fila['direccion'], $fila['tipo_fotografo']
        );
    }

    public static function desdeJson($d) {
        return new Fotografo(
            $d['if'] ?? null, $d['n'] ?? null, $d['pa'] ?? null,
            $d['sa'] ?? null, $d['t'] ?? null, $d['d'] ?? null, $d['tf'] ?? null
        );
    }

     public function toArray() {
        return [
            'if' => $this->idFotografo, 'n' => $this->nombre, 'pa' => $this->primerAp,
            'sa' => $this->segundoAp, 't' => $this->telefono, 'd' => $this->direccion,
            'tf' => $this->tipoFotografo
        ];
    }
}
?>