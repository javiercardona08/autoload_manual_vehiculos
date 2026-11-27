<?php

use Controller\VehiculoController;
use View\VistaVehiculo;

spl_autoload_register(function(string $class){
    $rutaArchivo = str_replace("\\","/", $class). '.php';
    $rutaArchivo = 'src/'. $rutaArchivo;
    require $rutaArchivo;
});

$vista = new VistaVehiculo();
$controller = new VehiculoController($vista);

$controller -> demostrar();
?>