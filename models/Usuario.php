<?php

namespace Model;

class Usuario extends ActiveRecord{

    // NOMBRE DE LA TABLA
    protected static string $tabla = 'usuario';

    // COLUMNAS DE LA TABLA 
    protected static array $columnaDB = [
        'id',
        'id_rol',
        'nombres',
        'apellidos',
        'cedula',
        'correo',
        'password_hash',
        'telefono',
        'estado',
        'fecha_registro'
    ];

    public int $id;
    public int $id_rol;
    public string $nombres;
    public string $apellidos;
    public string $cedula;
    public string $correo;
    public string $password_hash;
    public string $telefono;
    public int $estado;
    public string $fecha_registro;


    // CONSTRUCTOR
    public function __construct(array $args = []) {
        $this->id = (int) ($args['id'] ?? null);
        $this->id_rol = (int) ($args['id_rol'] ?? 1);
        $this->nombres = $args['nombres'] ?? '';
        $this->apellidos = $args['apellidos'] ?? '';
        $this->cedula = $args['cedula'] ?? '';
        $this->correo = $args['correo'] ?? '';
        $this->password_hash = $args['password_hash'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->estado = (int) ($args['estado'] ?? 1 );
        $this->fecha_registro = $args['fecha_registro'] ?? '';
    }
}