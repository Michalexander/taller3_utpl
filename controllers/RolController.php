<?php

namespace Controllers;

use Model\Rol;
use MVC\Router;

class RolController {

    // MOSTRAR FORMULARIO DE REGISTRO
    public static function crear(Router $router): void {

        $router->visualizar('roles/crear');
    }

    // GUARDAR ROL
    public static function guardar(): void {

        $rol = new Rol($_POST);

        $resultado = $rol->crear();

        if ($resultado) {
            echo 'ROL REGISTRADO CORRECTAMENTE';
        } else {
            echo 'ERROR AL REGISTRAR EL ROL';
        }
    }
}
