<?php

namespace Dwes\ProyectoVideoclub;

class CintaVideo extends Soporte{

    private $duracion;
//hereda de soporte + sus nuevos parametros
    public function __construct($tit, $num, $pre, $dur){
        parent::__construct($tit, $num, $pre);
        $this->duracion=$dur;
    }

    public function muestraResumen(){
        return "Título: ". $this->titulo . ", numero: " . $this->numero . ", precio: " . $this->getPrecio() . ", duración: " . $this->duracion;
    }
}

?>