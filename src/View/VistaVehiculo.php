<?php

namespace View;
use model\Vehiculo;

class VistaVehiculo {

/**
 * @param Vehiculo $vehiculo
 */
public function mostrarVehiculo(Vehiculo $Vehiculo){
    echo $Vehiculo ->mostrarInfo() . PHP_EOL;
}

public function mostrarSeparador() {
    echo str_repeat('-', 60) . PHP_EOL;
}

/**
 * @param string $titulo
 */
public function mostrarTitulo($titulo){
    echo PHP_EOL . "=== {$titulo} ===" .PHP_EOL;
}
}
?>