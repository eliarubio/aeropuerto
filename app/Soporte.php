<?php
//clase soporte

namespace Dwes\ProyectoVideoclub;

class Soporte{
    //parametros
    public $titulo;
    protected $numero;
    private $precio;
    //constante privada estatica del IVA
    private const IVA=21;

    //constructor pasa todos los parametros
    function __construct($tit,$num,$pre){
        $this->titulo=$tit;
        $this->numero=$num;
        $this->precio=$pre;
    }

    public bool $alquilado = false; 

    public function getPrecio(){
        return $this->precio;
    }

    public function getPrecioConIVA() : string{
        return $this->precio * (1 + self::IVA / 100);
    }

    public function getNumero(){
        return $this->numero;
    }

    public function muestraResumen(){
        return "Título: ". $this->titulo . ", numero: " . $this->numero . ", precio: " . $this->precio;
    }

    /**
     * Get the value of titulo
     */ 
    public function getTitulo()
    {
        return $this->titulo;
    }
}

?>