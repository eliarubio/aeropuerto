<?php

namespace Dwes\ProyectoVideoclub;

class Dvd extends Soporte{
    public $idiomas;
    private $formatPantalla;
//hereda de soporte + sus nuevos parametros
    public function __construct($tit, $num, $pre, $idi, $fp){
        parent::__construct($tit, $num, $pre);
        $this->idiomas=$idi;
        $this->formatPantalla=$fp;
    }

    public function muestraResumen(){
        return "Título: ". $this->titulo . ", numero: " . $this->numero . ", precio: " . $this->getPrecio() . ", idiomas: " . $this->idiomas . ", formato de la pantalla: " . $this->formatPantalla;
    }
    

}

?>