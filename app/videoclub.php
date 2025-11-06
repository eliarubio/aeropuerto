<?php

namespace Dwes\ProyectoVideoclub;
use Dwes\ProyectoVideoclub\Util\ClienteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;
use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\VideoclubException;

    class Videoclub{

    private $nombre;
    private $productos=[];
    private $numProductos = 0;
    private $socios=[];
    private $numSocios = 0;
    private $numProductosAlquilados = 0;
    private  $numTotalAlquileres = 0;

    public function __construct($nom)
    {
        
        $this->nombre=$nom;
    }

    public function getNumProductosAlquilados(): int
    {
        return $this->numProductosAlquilados;
    }

    public function getNumTotalAlquileres(): int
    {
        return $this->numTotalAlquileres;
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
        return $this;
    }

    public function incluirDvd($titulo, $precio, $idiomas, $pantalla){
        $this->numProductos++;
        $this->incluirProducto(new Dvd($titulo, $this->numProductos, $precio, $idiomas, $pantalla));
        echo "<br> DVD incluido con éxito!";
        return $this;
    }

    public function incluirJuego($titulo, $precio, $consola, $minJ, $maxJ){
        $this->numProductos++;
        $j=new Juego($titulo, $this->numProductos, $precio, $consola, $minJ, $maxJ);
        $this->incluirProducto($j);
        echo "<br> juego incluido con éxito!";
        return $this;

    }

    public function incluirSocio($nombre, $maxAlquileresConcurrentes= 3){
        $this->numSocios++;
        array_push($this->socios, new Cliente($nombre, $this->numSocios,$maxAlquileresConcurrentes));
        echo "Socio incluido con éxito.<br>"; 
        return $this;
    }
    //métodos auxiliares
    private function buscarCliente(int $numCliente): Cliente
    {
        foreach ($this->socios as $s) {
            if ($s->getNumero() === $numCliente) {
                return $s;
            }
        }
        throw new ClienteNoEncontradoException("El cliente con número {$numCliente} no existe.");
    }

    private function buscarSoporte(int $numSoporte): Soporte
    {
        foreach ($this->productos as $p) {
            if ($p->getNumero() === $numSoporte) {
                return $p;
            }
        }
        throw new SoporteNoEncontradoException("El soporte con número {$numSoporte} no existe.");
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
    //alquilar
    public function alquilaSocioProducto($numCliente, $numSoporte){

        //recorre el array que contiene todos los soportes añadidos hasta el momento
        foreach($this->productos as $p){

            //si el numero del soporte de alguno d los elementos es igual al dado por la funcion entra en otro foreach
            if($p->getNumero() == $numSoporte){

                //aqui igual, recorremos un array pero de los clientes/socios que alquilan nuestros productos/soportes
                foreach($this->socios as $s){

                    //si los numeros coinciden(igual que antes) entra en el if
                    if($s->getNumero() == $numCliente){

                        //si en el array de soportes alquilados de dicho cliente ya contiene ese producto entra en el primer of
                        if(in_array($p, $s->getSoporteAlquilado())){
                            throw new SoporteYaAlquiladoException("El cliente ya alquiló");
                        }//si no
                        else
                        {
                        //si el numero de alquilados del socio supera 2 no deja alquilar
                            if($s->getNumSoportesAlquilados()>=3){
                              
                                throw new CupoSuperadoException("El socio con el número: " . $s->getNumero() . " ya tiene alquilado " . $s->getNumSoportesAlquilados() . " soportes, no puede más.");
                            }else{
                                //agrega al array el soporte
                                $s->addSoporteAlquilado($p);
                                echo "<br>Soporte: " . $p->getTitulo() .". Alquilado por el socio número: " . $s->getNumero();
                                
                                //$s->setNumSoportesAlquilados($s->getNumSoportesAlquilados()+1);
                            }
                            
                        }
                    }else{
                        throw new ClienteNoEncontradoException("El cliente no ha sido encontrado");
                    }
                }
            }else{
                throw new SoporteNoEncontradoException("El soporte no se ha encontrado");
            }
        }
        return $this;
    }

    }

?>
