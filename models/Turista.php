<?php

namespace Model;

class Turista extends ActiveRecord {

    protected static string $tabla = 'turista';

    // Esta tabla utiliza id_usuario como PK y FK.
    // No debemos excluirlo del INSERT.
    protected static string $idTabla = '';

    protected static array $columnaDB = [
        'id',
        'nacionalidad',
        'idioma',
        'fecha_nacimiento'
    ];

    public int $id;
    public string $nacionalidad;
    public string $idioma;
    public string $fecha_nacimiento;

    public function __construct(array $args = []) {

        $this->id = (int) ($args['id'] ?? null);
        $this->nacionalidad = $args['nacionalidad'] ?? '';
        $this->idioma = $args['idioma'] ?? '';
        $this->fecha_nacimiento = $args['fecha_nacimiento'] ?? null;
    }
}
