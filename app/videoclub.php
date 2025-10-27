<?php

    include "Soporte.php";
    include "CintaVideo.php";
    include "Dvd.php";
    include "Juego.php";
    include "Cliente.php";

    class Videoclub{

    private $nombre;
    private $productos=[];
    private $numProductos = 0;
    private $socios=[];
    private $numSocios = 0;

    public function __construct($nom)
    {
        
        $this->nombre=$nom;
    }

    /*en este metodo pasamos un soporte y lo vamos a incluir en el array de productos y en cada funcion para incluir
    un soporte(cinta de video,dvd o juego) implementamos esta funcion
    */
    public function incluirProducto($producto){
        array_push($this->productos,$producto);
    }
    /*en cada incluir cogemos el numero de producto que seria como el identificador y lo aumentamos para que llevemos la cuenta de
    cuantos hay y de que no hay dos iguales*/
    public function incluirCintaVideo($titulo, $precio, $duracion){
        $this->numProductos++;
        $this->incluirProducto(new CintaVideo($titulo, $this->numProductos, $precio, $duracion));
        echo "<br> Cinta de Video incluido con éxito!";
    }

    public function incluirDvd($titulo, $precio, $idiomas, $pantalla){
        $this->numProductos++;
        $this->incluirProducto(new Dvd($titulo, $this->numProductos, $precio, $idiomas, $pantalla));
        echo "<br> DVD incluido con éxito!";
    }

    public function incluirJuego($titulo, $precio, $consola, $minJ, $maxJ){
        $this->numProductos++;
        $j=new Juego($titulo, $this->numProductos, $precio, $consola, $minJ, $maxJ);
        $this->incluirProducto($j);
        echo "<br> juego incluido con éxito!";

    }

    public function incluirSocio($nombre, $maxAlquileresConcurrentes= 3){
        $this->numSocios++;
        array_push($this->socios, new Cliente($nombre, $this->numSocios,$maxAlquileresConcurrentes));
    }

    //muestra todo el array de productos
    public function listarProductos(){
        echo "<br>Lista de productos: <br>";
        var_dump($this->productos);
        echo "<br>------------";
    }

    //muestra todo el array de socios
    public function listarSocios(){
        echo "<br>Lista de socios: <br>";
        var_dump($this->socios);
        echo "<br>------------";
    }

    public function alquilaSocioProducto($numCliente, $numSoporte){
        foreach($this->productos as $p){
            if($p->getNumero() == $numSoporte){
                foreach($this->socios as $s){
                    if($s->getNumero() == $numCliente){
                        echo "<br>Soporte: " . $p->getTitulo() .". Alquilado por el socio número: " . $s->getNumero();
                    }
                }
            }
        }
    }

    }

?>
