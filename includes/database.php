<?php

function conectarBD() :PDO{

    $host = 'localhost';
    $dbname = 'boleteria_tren';
    $usuario = 'root';
    $password = '';

    try{
        $pdo = new PDO("mysql:host=$host;dbname=$dbname" , $usuario , $password);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
        return $pdo;
    }catch( PDOException $e){
        // exit;
        error_log($e->getMessage());

        throw new RuntimeException(
            'Error al conectar con la base de datos.'
        );
    }

}