<?php

require_once __DIR__ . "/Vehiculo.php";

class Moto extends Vehiculo {
    private $cilindrada;

    public function __construct($marca, $estado, $cilindrada) {
        parent::__construct($marca, "Moto", $estado);
        $this->cilindrada = $cilindrada;
    }

    public function getCilindrada(){
        return $this->cilindrada;
    }

    public function setCilindrada($cilindrada) {
        $this->cilindrada = $cilindrada;
    }

    public function mostrarInfo() {
        return parent::mostrarInfo() . " | Cilindrada: {$this->cilindrada}";
    }
}
