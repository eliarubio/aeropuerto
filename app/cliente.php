<?php
include_once("Soporte.php");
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
            if($boolean = in_array($i,$this->soporteAlquilado)){
                $boolean =true;
            }
        }
        return $boolean;
    }
//comprueba si el soporte está alquilado y si no ha superado el cupo de alquileres
//al alquilar, incrementará el numSoportesAlquilados y almacena el soporte en el array
    public function alquilar(Soporte $s): bool{
         for($i=0; $i<count($this->soporteAlquilado); $i++){
            if($boolean = in_array($i,$this->soporteAlquilado)){
                $boolean =true;
            }
        }
        
        if($boolean = false){
            echo "El soporte está ya alquilado";
            return false;
        }else{
            if($s < $this->maxAlquilerConcurrente){
                $this->numSoportesAlquilados++;
                array_push($soporteAlquilado, $s);
                echo "Soporte alquilado con éxito";
                return true;
            }else{
                echo "El soporte ha superado el cupo de alquileres";
                return false;
            }
        }  
    }
    //comprobar que el soporte estaba alquilado y actualizar la cantidad de soportes alquilados
    public function devolver(int $numSoporte): bool{
        
        if(sel::tieneAlquilado( Soporte $s->getNumero())= false){
            echo "el soporte no estaba alquilado";
            return false;
        }else{
            echo "El soporte si estaba alquilado";
            $this->numSoportesAlquilado--;
            return true;
        }
        
        return false;
    }


}
?>