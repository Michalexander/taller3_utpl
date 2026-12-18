<?php

namespace Controllers;

use Model\Turista;
use MVC\Router;

class TuristaController {

    // MOSTRAR FORMULARIO DE REGISTRO
    public static function crear(Router $router): void {

        $router->visualizar('turistas/crear');
    }

    // GUARDAR TURISTA
    public static function guardar(): void {

        $turista = new Turista($_POST);

        $resultado = $turista->crear();

        if ($resultado) {
            echo 'TURISTA REGISTRADO CORRECTAMENTE';
        } else {
            echo 'ERROR AL REGISTRAR EL TURISTA';
        }
    }
}
