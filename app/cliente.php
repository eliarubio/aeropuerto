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
            if($alquilado = in_array($i,$this->soporteAlquilado)){
                $alquilado =true;
            }
        }
        return $alquilado;
    }
//comprueba si el soporte está alquilado y si no ha superado el cupo de alquileres
//al alquilar, incrementará el numSoportesAlquilados y almacena el soporte en el array
    public function alquilar(Soporte $s): bool{
         for($i=0; $i<count($this->soporteAlquilado); $i++){
            if($alquilado = in_array($i,$this->soporteAlquilado)){
                $alquilado =true;
            }
        }
        
        if($alquilado = true){
            echo "El soporte está ya alquilado";
            return true;
        }else{
            if( $this->maxAlquilerConcurrente > 3 ){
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
        $res=true;

        for($i=0;$i<count($this->soporteAlquilado);$i++){
           if($this->soporteAlquilado[$i]->getNumero() == $numSoporte){
            
            $res= "El soporte está alquilado".true;

            //si el soporte estaba alquilado lo quitamos y actualizamos la cantidad de los alquilados
            array_splice($soporteAlquilado, $i, 1); //esto elimina el elemento seleccionado (array, posición del elemento, cantidad)
            $this->numSoportesAlquilados--;

           }else{
            $res="El soporte no estaba alquilado ". false;
           }
        }
        return $res;
        
    }
    //informa de cuantos alquileres tiene el cliente y los muestra
    public function listarAlquileres(): void{
        var_dump($this->soporteAlquilado);
    }


}
?>