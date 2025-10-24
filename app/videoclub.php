<?php

class Videoclub{
    public function __construct(
         protected $nombre,
        protected $productos=[],
        protected $numProductos,
        protected $socios=[],
        protected $numSocios
    )
    {
        
    }
}

?>