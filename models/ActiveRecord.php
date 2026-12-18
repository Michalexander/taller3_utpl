<?php

namespace Model;

use PDO;

class ActiveRecord{

    // BASE DE DATOS
    protected static PDO $db;
    protected static string $tabla = '';
    protected static array $columnaDB = [];
    
    // GUARDANDO ERRORES
    protected static array $alertas = [];

    // IDENTIFICADOR
    public int $id;

    // DEFINICION DE CONEXION A LA BASE DE DATOS. 
    public static function setDB(PDO $database) : void{
        self::$db = $database;
    }

    // OBTENER LOS ARTRIBUTOS PASANDO EL OBJETO
    public function atributos() : array{
        $atributos = [];
        
        foreach(static::$columnaDB as $columna){
            if($columna === 'id' || $columna === 'fecha_registro'){
                continue;
            }
            $atributos[$columna] = $this->$columna;
        }

        return $atributos;
    }

    // CREAR 
    public function crear() :bool{
        
        $atributos = $this->atributos();

        $sql = "INSERT INTO " .static::$tabla . " ( ";
        $sql .=  join(', ' , array_keys($atributos));
        $sql .=  " ) VALUES ( :";
        $sql .= join(', :' , array_keys($atributos));
        $sql .= ") ";

        $stmt = self::$db->prepare($sql);
        $resultado = $stmt -> execute($atributos);

        return $resultado;

        
    }

}