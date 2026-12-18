<?php
namespace Model;

class Rol extends ActiveRecord {

    // NOMBRE DE LA TABLA
    protected static string $tabla = 'rol';

    // COLUMNAS DE LA TABLA
    protected static array $columnaDB = [
        'id',
        'nombre',
        'descripcion',
        'id_tipo_rol'
    ];

    // PROPIEDADES
    public int $id;
    public string $nombre;
    public string $descripcion;
    public int $id_tipo_rol;

    // CONSTRUCTOR
    public function __construct(array $args = []) {

        $this->id = (int) ($args['id'] ?? null);
        $this->nombre = $args['nombre'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
        $this->id_tipo_rol = (int) ($args['id_tipo_rol'] ?? 1);
    }
}
