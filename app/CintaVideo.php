<?php

class CintaVideo extends Soporte{

    private $duracion;

    public function __construct($tit, $num, $pre, $dur){
        parent::__construct($tit, $num, $pre);
        $this->duracion=$dur;
    }
/*
    public function muestraResumen(){
        return "Título: ". $this->titulo . ", numero: " . $this->numero . ", precio: " . $this->precio;
    }
*/
}

?>