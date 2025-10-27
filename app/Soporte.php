<?php
//clase soporte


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

    public function getPrecio(){
        return $this->precio;
    }

    public function getPrecioConIVA() : string{
        //se que no es asi pero por ahora hago que sume el IVA
        return $this->precio+self::IVA;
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