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
    public function alquilar(Soporte $s): self{
       
        if ($s->alquilado) {
            throw new SoporteYaAlquiladoException("El soporte ya está alquilado.");
        }

        if ($this->numSoportesAlquilados >= $this->maxAlquilerConcurrente) {
            throw new CupoSuperadoException("El cliente ha superado el cupo de alquileres.");
        }

        if ($this->tieneAlquilado($s)) {
            throw new SoporteYaAlquiladoException("El cliente ya tiene alquilado este soporte.");
        }

        $this->soporteAlquilado[] = $s;
        $this->numSoportesAlquilados++;
        $s->alquilado = true;

        echo "Soporte alquilado con éxito.<br>";
        return $this;
     
    }

    //comprobar que el soporte estaba alquilado y actualizar la cantidad de soportes alquilados
   
    public function devolver(int $numSoporte){

        foreach($this->soporteAlquilado as $i => $soporte){

            if ($soporte->getNumero() === $numSoporte) {
                $soporte->alquilado = false;
                unset($this->soporteAlquilado[$i]);
                $this->numSoportesAlquilados--;

                echo "Soporte devuelto correctamente.<br>";
                return $this;

           }
        }
        throw new SoporteNoEncontradoException("El soporte no estaba alquilado, no se puede devolver");
        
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