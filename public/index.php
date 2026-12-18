
<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../includes/funciones.php';
require_once __DIR__ . '/../includes/app.php';

use MVC\Router;
use Controllers\UsuarioController;
use Controllers\RolController;
use Controllers\TuristaController;

$router = new Router();

// RUTAS GET
$router->get('/usuarios/crear', [UsuarioController::class, 'crear']);

// RUTAS POST
$router->post('/usuarios/guardar', [UsuarioController::class, 'guardar']);


$router->get('/roles/crear', [RolController::class, 'crear']);

$router->post('/roles/guardar', [RolController::class, 'guardar']);


$router->get('/turistas/crear', [TuristaController::class, 'crear']);

$router->post('/turistas/guardar', [TuristaController::class, 'guardar']);


// COMPROBAR RUTAS
$router->comprobarRutas();
