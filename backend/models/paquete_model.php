<?php
class Paquete{
    //num_paquete, descripcion, contenido, precio
    private $numPaquete;
    private $descripcion;
    private $contenido;
    private $precio;

    public function __construct($numPaquete = null, $descripcion = null, $contenido = null, $precio = null) {
        $this->numPaquete = $numPaquete;
        $this->descripcion = $descripcion;
        $this->contenido = $contenido;
        $this->precio = $precio;
    }

    public function getNumPaquete() { return $this->numPaquete; }
    public function getDescripcion() { return $this->descripcion; }
    public function getContenido() { return $this->contenido; }
    public function getPrecio() { return $this->precio; }

    public function setNumPaquete($v) { $this->numPaquete = $v; }
    public function setDescripcion($v) { $this->descripcion = $v; }
    public function setContenido($v) { $this->contenido = $v; }
    public function setPrecio($v) { $this->precio = $v; }

    public static function desdeFila($fila) {
        return new Paquete(
            $fila['num_paquete'], $fila['descripcion'], $fila['contenido'], $fila['precio']
        );
    }

    public static function desdeJson($d) {
        return new Paquete(
            $d['np'] ?? null, $d['desc'] ?? null, $d['cont'] ?? null, $d['p'] ?? null
        );
    }

    public function toArray() {
        return [
            'np' => $this->numPaquete, 'desc' => $this->descripcion, 
            'cont' => $this->contenido, 'p' => $this->precio
        ];
    }
}
?>