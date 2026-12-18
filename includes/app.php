<?php

use Model\ActiveRecord;

// Conexión a la base de datos
require_once __DIR__ . '/database.php';

// Funciones generales
require_once __DIR__ . '/funciones.php';

// Composer Autoload
require_once __DIR__ .'/../vendor/autoload.php';

// Inicializar conexión
$db = conectarBD();
ActiveRecord::setDB($db);

