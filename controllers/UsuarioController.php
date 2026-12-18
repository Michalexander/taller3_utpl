<?php

namespace Controllers;

use Model\Usuario;
use MVC\Router;

class UsuarioController {

    // MOSTRAR FORMULARIO DE REGISTRO
    public static function crear(Router $router): void {

        $router->visualizar('usuarios/crear');
    }

    // GUARDAR USUARIO
    public static function guardar(): void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario = new Usuario($_POST);

            $usuario->password_hash = password_hash(
                $_POST['password'] ?? '',
                PASSWORD_DEFAULT
            );

            $resultado = $usuario->crear();

            if ($resultado) {
                header('Location: /usuarios');
                exit;
            }

            echo 'Error al registrar el usuario';
        }
    }
}