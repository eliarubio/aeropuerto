<?php

namespace Dwes\ProyectoVideoclub;

class Juego extends Soporte{

    public $consola;
    private $minNumJugadores;
    private $maxNumJugadores;

//hereda de soporte + sus nuevos parametros
    public function __construct($tit, $num, $pre, $con , $min, $max){
        parent::__construct($tit, $num, $pre);
        $this->consola=$con;
        $this->minNumJugadores=$min;
        $this->maxNumJugadores=$max;
    }

    public function muestraResumen(){
        return "Título: ". $this->titulo . ", numero: " . $this->numero . ", precio: " . $this->getPrecio() . ", consola: " . $this->consola . ", mínimo Jugadores: " . $this->minNumJugadores . ", máximo Jugadores" . $this->maxNumJugadores;
    }

    public function muestraJugadoresPosibles(){
        
        if($this->maxNumJugadores<=1){
            //si el juego es de un solo jugador entra en este if
            return "Para un Jugador";
        }else if($this->minNumJugadores>=2){
            //si el juego necesita a más de un jugador como minimo entra
            return "De " . $this->minNumJugadores . " a " . $this->maxNumJugadores . " Jugadores.";
        }else{
            //sino es ninguna de las anteriores mostramos todos los jugadores que puede haber
            return "Para " . $this->maxNumJugadores ." Jugadores.";
        }
        
    }
}


?>