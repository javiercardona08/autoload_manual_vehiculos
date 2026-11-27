<?php
// importacion de Modelos

namespace Controller;
use Model\Auto;
use Model\Moto;
use Model\Vehiculo;

// importacion de Vista
use View\VistaVehiculo;

class VehiculoController {
    private $Vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $Vista){
        $this -> Vista = $Vista;
    }

// Demostración
public function demostrar(){
    $this -> Vista -> mostrarTitulo("Demostración de POO - Vehiculos MVC ADSO 3314171");
    $Vehiculos = array(
        new Vehiculo("Genérica", "vehiculo", "Disponible"),
        new Auto("Ford", "Nuevesitico", 2),
        new Auto("Volkswagen", "Usado", 5),
        new Moto("Yamaha", "Nuevo", 150),
        new Moto("Susuki", "En reparación", 250),
    );

    foreach ($Vehiculos as $Vehiculo){
        $this -> Vista -> mostrarVehiculo($Vehiculo);
    }
}
}
?>
