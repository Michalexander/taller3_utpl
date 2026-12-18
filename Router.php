<?php
namespace MVC;

class Router {

    // ALMACENAR LAS RUTAS GET
    protected array $rutasGET = [];

    // ALMACENAR RUTAS POST 
    protected array $rutasPOST = [];


    // REGISTRAR RUTAS GET
    public function get(string $url , array $function) : void{
        $this -> rutasGET[$url] = $function; 
    }

    // REGISTRAR RUTAS POST 
    public function post(string $url , array $function) : void {
        $this -> rutasPOST[$url] = $function;
    }

    public function comprobarRutas() :void{

        // OBTENEMOS RUTA
        $rutaActual = parse_url($_SERVER['REQUEST_URI'] , PHP_URL_PATH);
        $metodo = $_SERVER['REQUEST_METHOD'];

        if($metodo == 'GET'){
            $funcion = $this->rutasGET[$rutaActual] ?? null;
        }else{
            $funcion = $this->rutasPOST[$rutaActual] ?? null;
        }

        if($funcion){
            call_user_func($funcion , $this);
        }else{
            echo 'PAGINA NO EXISTE';
        }
    }

    public function visualizar(string $views, array $datos = []) : void{

        foreach($datos as $key => $value ){
            // EL SIGNO DE DOBLE DOLAR, ES PARA QUE INDICE SE CONVIERTA EN UNA VARIABLE Y GUARDE SU VALOR
            $$key = $value;
        }

        ob_start(); // GUARDA EN MEMORIA LA VISTA

        include_once __DIR__ .'/views/'.$views.'.php';
        $contenido = ob_get_clean(); // LIMPIA EL BUFFER
        include_once __DIR__ ."/views/layout.php";
    }

}