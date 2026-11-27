<?php

require_once __DIR__ . "/../model/Vehiculo.php";
require_once __DIR__ . "/../model/Auto.php";
require_once __DIR__ . "/../model/Moto.php";

require_once __DIR__ . "/../view/VistaVehiculo.php";

class VehiculoController {
    private $vista;

    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista) {
        $this->vista = $vista;
    }

    public function demostrar(){
        $this->vista->mostrarTitulo("Demostración de POO - Vehículos MVC ADSO 3314171");
        $vehiculos = array(
            new Vehiculo("Genérica", "vehiculo", "Disponible"),
            new Auto("Ford", "Nuevesitico", 2),
            new Auto("Volkswagen", "Usado", 5),
            new Moto("Yamaha", "Nuevo", 150),
            new Moto("Suzuki", "En reparación", 250),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo){
            $this->vista->mostrarVehiculo($vehiculo);
        }

        $this->vista->mostrarSeparador();
    }
}
