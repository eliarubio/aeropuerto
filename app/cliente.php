<?php

namespace Dwes\ProyectoVideoclub;
use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;
use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;

class Cliente {

//parámetros
    private $soporteAlquilado = [];
    private $numSoportesAlquilados;
//constructor 
    public function __construct(
        public $nombre,
        private $numero,
        //maxAlquilerConcurrente es opcional, si no se mete ningún valor se pone por defecto 3
        private $maxAlquilerConcurrente = 3){ }
    
    //getter numero
        public function getNumero()
        {
                return $this->numero;
        }
    //setter numero
        public function setNumero($numero): self
        {
                $this->numero = $numero;

                return $this;
        }
    //getter numSoportesAlquilados
    public function getNumSoportesAlquilados()
    {
        return $this->numSoportesAlquilados;
    }

    //método que muestra el nombre y la cantidad de alquileres
    public function muestraResumen(){
        return $this->nombre. "la cantidad de alquileres es: ".count($this->soporteAlquilado);
    }
    //recorre el array de soportes y comprueba si está el soporte
    public function tieneAlquilado(Soporte $s): bool{
        
        for($i=0; $i<count($this->soporteAlquilado); $i++){
            if($alquilado = in_array($i,$this->soporteAlquilado)){
                $alquilado =true;
            }
        }
        return $alquilado;
    }

//comprueba si el soporte está alquilado y si no ha superado el cupo de alquileres
//al alquilar, incrementará el numSoportesAlquilados y almacena el soporte en el array
    public function alquilar(Soporte $s){
       
        foreach ($this->soporteAlquilado as $so){
            if($so === $s){
                throw new SoporteYaAlquiladoException("El soporte ya está alquilado por este cliente.");
                
            }
        }

        if($this->numSoportesAlquilados >= $this->maxAlquilerConcurrente){
            throw new CupoSuperadoException("El cliente ha superado el cupo de alquileres");
            
        }

        array_push($this->soporteAlquilado, $s);
        $this->numSoportesAlquilados++;
        echo "Soporte alquilado con éxito <br>";
        $s->alquilado = true;
        return $this;
     
}
    //comprobar que el soporte estaba alquilado y actualizar la cantidad de soportes alquilados
   
    public function devolver(int $numSoporte){

        foreach($this->soporteAlquilado as $i => $soporte){

           if($soporte->getNumero() === $numSoporte){

            array_splice($this->soporteAlquilado, $i, 1); //esto elimina el elemento seleccionado (array, posición del elemento, cantidad)
            $this->numSoportesAlquilados--;
            echo "Soporte devuelto con éxito <br>";
            $soporte->alquilado = false;
            return $this;

           }
        }
        throw new SoporteNoEncontradoException("El soporte no estaba alquilado, no se puede devolver");
        return $this;
    }

    //informa de cuantos alquileres tiene el cliente y los muestra
    public function listarAlquileres(): void{
       echo "El cliente tiene ".count($this->soporteAlquilado)."<br>";
       foreach($this->soporteAlquilado as $i){

        echo "Los títulos son: ".$i->getTitulo()."<br>";
       }
    }



    /**
     * Get the value of soporteAlquilado
     */ 
    public function getSoporteAlquilado()
    {
        return $this->soporteAlquilado;
    }

    public function addSoporteAlquilado($s) {
        array_push($this->soporteAlquilado, $s);
        $this->numSoportesAlquilados++;
    }

    /**
     * Set the value of numSoportesAlquilados
     *
     * @return  self
     */ 
    public function setNumSoportesAlquilados($numSoportesAlquilados)
    {
        $this->numSoportesAlquilados = $numSoportesAlquilados;

        return $this;
    }
}
?>